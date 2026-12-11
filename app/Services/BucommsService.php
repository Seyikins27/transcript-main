<?php

namespace App\Services;

use App\Enums\DeliveryMode;
use App\Enums\RequestType;
use App\Models\TranscriptRequest;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class BucommsService
{
    public function isConfigured(): bool
    {
        if (! (bool) config('services.bucomms.enabled', true)) {
            return false;
        }

        return $this->resolveRootUrl() !== null
            && ! empty(config('services.bucomms.email'))
            && ! empty(config('services.bucomms.password'));
    }

    public function forgetTokenCache(): void
    {
        $authUrl = $this->authUrl();
        $email = (string) config('services.bucomms.email');

        if ($authUrl && $email !== '') {
            Cache::forget('bucomms_token_' . md5($authUrl . '|' . strtolower($email)));
        }
    }

    /**
     * Verify authentication and connectivity against the BUCOMMS API.
     *
     * @return array<string, mixed>
     */
    public function testConnection(): array
    {
        if (! (bool) config('services.bucomms.enabled', true)) {
            return [
                'status' => false,
                'message' => 'BUCOMMS integration is currently disabled.',
            ];
        }

        if ($this->resolveRootUrl() === null || empty(config('services.bucomms.email')) || empty(config('services.bucomms.password'))) {
            return [
                'status' => false,
                'message' => 'BUCOMMS base URL, service email, and password are required.',
            ];
        }

        try {
            $this->getToken(forceRefresh: true);
            $positions = $this->getOfficePositions();
            $templates = $this->getTemplates();

            return [
                'status' => true,
                'message' => sprintf(
                    'Connected to BUCOMMS (%s). Verified %d office position(s) and %d template(s).',
                    $this->resolveRootUrl(),
                    count($positions),
                    count($templates)
                ),
                'office_positions_count' => count($positions),
                'templates_count' => count($templates),
            ];
        } catch (Throwable $e) {
            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function resolveRootUrl(): ?string
    {
        $raw = trim((string) (config('services.bucomms.base_url') ?: config('services.bucomms.auth_url') ?: ''));
        if ($raw === '') {
            return null;
        }

        $root = preg_replace('#/(?:api(?:/v1)?(?:/auth/login|/login)?)/?$#i', '', rtrim($raw, '/'));

        return $root !== '' ? rtrim($root, '/') : null;
    }

    public function authUrl(): ?string
    {
        $explicit = trim((string) config('services.bucomms.auth_url'));
        if ($explicit !== '') {
            return $explicit;
        }

        $root = $this->resolveRootUrl();

        return $root ? "{$root}/api/v1/auth/login" : null;
    }

    public function apiV1Url(string $path): string
    {
        $root = $this->resolveRootUrl();
        if (! $root) {
            throw new RuntimeException('BUCOMMS base URL is not configured.');
        }

        return "{$root}/api/v1/" . ltrim($path, '/');
    }

    public function getToken(bool $forceRefresh = false): string
    {
        $authUrl = $this->authUrl();
        $email = (string) config('services.bucomms.email');
        $password = (string) config('services.bucomms.password');

        if (! $authUrl || $email === '' || $password === '') {
            throw new RuntimeException('BUCOMMS authentication credentials are not configured.');
        }

        $cacheKey = 'bucomms_token_' . md5($authUrl . '|' . strtolower($email));
        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        $cached = Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $response = Http::acceptJson()
            ->timeout((int) config('services.bucomms.timeout', 15))
            ->post($authUrl, [
                'email' => $email,
                'password' => $password,
                'device_name' => (string) config('services.bucomms.device_name', 'transcript-portal'),
            ]);

        $json = $response->json();
        $token = is_array($json) ? ($json['token'] ?? null) : null;

        if (! $response->successful() || ! is_string($token) || $token === '') {
            $message = is_array($json) ? ($json['message'] ?? 'Unable to authenticate with BUCOMMS.') : 'Unable to authenticate with BUCOMMS.';
            throw new RuntimeException($message);
        }

        Cache::put($cacheKey, $token, now()->addMinutes(55));

        return $token;
    }

    /**
     * Dispatch a new internal communication (memo) to BUCOMMS for a transcript request.
     *
     * @return array<string, mixed>
     */
    public function dispatchForTranscriptRequest(TranscriptRequest $transcriptRequest): array
    {
        if (! $this->isConfigured()) {
            return [
                'status' => false,
                'skipped' => true,
                'message' => 'BUCOMMS integration is not configured.',
            ];
        }

        if ($transcriptRequest->resolvedBucommsMemoId() !== null) {
            return [
                'status' => true,
                'already_dispatched' => true,
                'memo_id' => $transcriptRequest->resolvedBucommsMemoId(),
                'message' => 'Transcript request already linked to BUCOMMS memo.',
            ];
        }

        try {
            $transcriptRequest->loadMissing([
                'transcript_type.approval_process.approver',
                'requester',
                'school_detail.program',
                'country',
                'state',
            ]);

            $payload = $this->buildMemoPayload($transcriptRequest);
            if ($payload === null) {
                $message = 'No BUCOMMS approvers or default recipient configured for this transcript type.';
                $transcriptRequest->updateQuietly([
                    'bucomms_sync_error' => $message,
                ]);

                return [
                    'status' => false,
                    'skipped' => true,
                    'message' => $message,
                ];
            }

            $response = $this->request('post', 'memos', $payload);
            $memoData = is_array($response['data'] ?? null) ? $response['data'] : [];
            $memoId = ! empty($memoData['id']) ? (string) $memoData['id'] : null;

            if (! $memoId) {
                throw new RuntimeException('BUCOMMS did not return a memo ID.');
            }

            $snapshot = $this->extractTrackingSnapshot($memoData);

            $transcriptRequest->updateQuietly([
                'bucomms_memo_id' => $memoId,
                'bucomms_template_id' => $payload['memo_template_id'] ?? ($memoData['memo_template_id'] ?? null),
                'bucomms_status' => $snapshot['tracking_summary']['overall_status'] ?? null,
                'bucomms_status_label' => $snapshot['tracking_summary']['status_label'] ?? null,
                'bucomms_tracking_data' => $snapshot,
                'bucomms_synced_at' => now(),
                'bucomms_sync_error' => null,
            ]);

            return [
                'status' => true,
                'memo_id' => $memoId,
                'data' => $snapshot,
                'message' => (string) ($response['message'] ?? 'Communication dispatched to BUCOMMS.'),
            ];
        } catch (Throwable $e) {
            Log::warning('BUCOMMS memo dispatch failed for transcript request ' . $transcriptRequest->id . ': ' . $e->getMessage());

            $transcriptRequest->updateQuietly([
                'bucomms_sync_error' => $e->getMessage(),
            ]);

            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Fetch and cache the latest tracking status, workflow actions, comments, and replies from BUCOMMS.
     *
     * @return array<string, mixed>|null
     */
    public function syncMemoTracking(TranscriptRequest $transcriptRequest, bool $force = false): ?array
    {
        $memoId = $transcriptRequest->resolvedBucommsMemoId();
        if (! $memoId) {
            return null;
        }

        $cached = is_array($transcriptRequest->bucomms_tracking_data) ? $transcriptRequest->bucomms_tracking_data : null;
        $ttl = max(0, (int) config('services.bucomms.status_cache_ttl', 30));

        if (
            ! $force
            && $cached !== null
            && $ttl > 0
            && $transcriptRequest->bucomms_synced_at !== null
            && $transcriptRequest->bucomms_synced_at->diffInSeconds(now()) < $ttl
        ) {
            return $cached;
        }

        if (! $this->isConfigured()) {
            return $cached;
        }

        try {
            $response = $this->request('get', "memos/{$memoId}");
            $memoData = is_array($response['data'] ?? null) ? $response['data'] : [];
            $snapshot = $this->extractTrackingSnapshot($memoData);

            $transcriptRequest->updateQuietly([
                'bucomms_memo_id' => $memoId,
                'bucomms_template_id' => $memoData['memo_template_id'] ?? $transcriptRequest->bucomms_template_id,
                'bucomms_status' => $snapshot['tracking_summary']['overall_status'] ?? $transcriptRequest->bucomms_status,
                'bucomms_status_label' => $snapshot['tracking_summary']['status_label'] ?? $transcriptRequest->bucomms_status_label,
                'bucomms_tracking_data' => $snapshot,
                'bucomms_synced_at' => now(),
                'bucomms_sync_error' => null,
            ]);

            return $snapshot;
        } catch (Throwable $e) {
            Log::info('BUCOMMS tracking sync failed for memo ' . $memoId . ': ' . $e->getMessage());

            $transcriptRequest->updateQuietly([
                'bucomms_sync_error' => $e->getMessage(),
            ]);

            return $cached;
        }
    }

    /**
     * Lightweight status polling helper (`GET /api/v1/memos/{memo_id}/status`).
     *
     * @return array<string, mixed>|null
     */
    public function getMemoStatus(string $memoId): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $response = $this->request('get', "memos/{$memoId}/status");

        return is_array($response['data'] ?? null) ? $response['data'] : null;
    }

    /**
     * Post a reply onto a delivered/completed BUCOMMS memo (`POST /api/v1/memos/{memo_id}/reply`).
     *
     * @return array<string, mixed>
     */
    public function replyToMemo(TranscriptRequest $transcriptRequest, string $message): array
    {
        $memoId = $transcriptRequest->resolvedBucommsMemoId();
        if (! $memoId) {
            throw new RuntimeException('No BUCOMMS memo is linked to this transcript request.');
        }

        $response = $this->request('post', "memos/{$memoId}/reply", [
            'message' => $message,
        ]);

        if (is_array($response['data'] ?? null)) {
            $snapshot = $this->extractTrackingSnapshot($response['data']);
            $transcriptRequest->updateQuietly([
                'bucomms_status' => $snapshot['tracking_summary']['overall_status'] ?? $transcriptRequest->bucomms_status,
                'bucomms_status_label' => $snapshot['tracking_summary']['status_label'] ?? $transcriptRequest->bucomms_status_label,
                'bucomms_tracking_data' => $snapshot,
                'bucomms_synced_at' => now(),
                'bucomms_sync_error' => null,
            ]);
        }

        return $response;
    }

    /**
     * Add a trail comment onto an active BUCOMMS workflow memo (`POST /api/v1/memos/{memo_id}/comments`).
     *
     * @return array<string, mixed>
     */
    public function addComment(TranscriptRequest $transcriptRequest, string $comment, int $viewStatus = 0): array
    {
        $memoId = $transcriptRequest->resolvedBucommsMemoId();
        if (! $memoId) {
            throw new RuntimeException('No BUCOMMS memo is linked to this transcript request.');
        }

        $response = $this->request('post', "memos/{$memoId}/comments", [
            'comment' => $comment,
            'view_status' => $viewStatus,
        ]);

        if (is_array($response['data'] ?? null)) {
            $snapshot = $this->extractTrackingSnapshot($response['data']);
            $transcriptRequest->updateQuietly([
                'bucomms_status' => $snapshot['tracking_summary']['overall_status'] ?? $transcriptRequest->bucomms_status,
                'bucomms_status_label' => $snapshot['tracking_summary']['status_label'] ?? $transcriptRequest->bucomms_status_label,
                'bucomms_tracking_data' => $snapshot,
                'bucomms_synced_at' => now(),
                'bucomms_sync_error' => null,
            ]);
        }

        return $response;
    }

    /**
     * Fetch office positions directory from BUCOMMS (`GET /api/v1/office-positions`).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getOfficePositions(?string $query = null): array
    {
        $params = array_filter(['q' => $query], static fn ($v) => $v !== null && $v !== '');
        $response = $this->request('get', 'office-positions', $params);

        return is_array($response['data'] ?? null) ? $response['data'] : [];
    }

    /**
     * Fetch available workflow/form templates from BUCOMMS (`GET /api/v1/templates`).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTemplates(bool $workflowOnly = false): array
    {
        if (! $this->isConfigured()) {
            return [];
        }

        $params = $workflowOnly ? ['workflow_only' => true] : [];
        $response = $this->request('get', 'templates', $params);

        return is_array($response['data'] ?? null) ? $response['data'] : [];
    }

    /**
     * Build the `POST /api/v1/memos` payload for a TranscriptRequest.
     *
     * @return array<string, mixed>|null
     */
    public function buildMemoPayload(TranscriptRequest $transcriptRequest): ?array
    {
        $transcriptType = $transcriptRequest->transcript_type;
        $requester = $transcriptRequest->requester;

        $approvers = $transcriptType
            ? $transcriptType->approval_process
                ->filter(fn ($step): bool => (bool) ($step->approver?->active) && ! empty($step->approver?->office_position_id))
                ->sortBy(fn ($step): int => (int) $step->order)
                ->map(fn ($step): string => $step->approver->approver_model_id)
                ->values()
                ->all()
            : [];

        $templateId = $transcriptType?->bucomms_template_id
            ?: (config('services.bucomms.memo_template_id') ? (int) config('services.bucomms.memo_template_id') : null);

        $to = [];
        $through = [];
        $direct = false;

        if (count($approvers) >= 2) {
            $to = [$approvers[count($approvers) - 1]];
            $through = array_slice($approvers, 0, count($approvers) - 1);
            $direct = false;
        } elseif (count($approvers) === 1) {
            $to = [$approvers[0]];
            $through = [];
            $direct = $templateId === null;
        } else {
            $defaultTo = trim((string) config('services.bucomms.default_to'));
            if ($defaultTo !== '') {
                $to = array_values(array_filter(array_map('trim', explode(',', $defaultTo))));
            }
            $direct = $templateId === null;
        }

        if (empty($to)) {
            return null;
        }

        $requesterName = trim((string) ($requester?->name ?? 'Requester'));
        $matric = trim((string) ($transcriptRequest->school_detail?->matric_number ?: $requester?->matric_number ?: 'N/A'));
        $trackingCode = (string) ($transcriptRequest->tracking_id ?: $transcriptRequest->id);

        $subject = mb_substr(
            sprintf('Transcript Request [%s] - %s (%s)', $trackingCode, $requesterName, $matric),
            0,
            490
        );

        $body = $this->renderMemoBody($transcriptRequest);

        $payload = [
            'subject' => $subject,
            'body' => $body,
            'to' => $to,
            'direct' => $direct,
            'priority' => (string) config('services.bucomms.priority', 'normal'),
        ];

        if (! empty($through)) {
            $payload['through'] = $through;
        }

        if ($templateId !== null) {
            $payload['memo_template_id'] = (int) $templateId;
        }

        $officePositionId = config('services.bucomms.office_position_id');
        if (! empty($officePositionId)) {
            $payload['office_position_id'] = (int) $officePositionId;
            $payload['personal_capacity'] = false;
        } else {
            $payload['personal_capacity'] = true;
        }

        return $payload;
    }

    protected function renderMemoBody(TranscriptRequest $transcriptRequest): string
    {
        $requester = $transcriptRequest->requester;
        $transcriptType = $transcriptRequest->transcript_type;
        $school = $transcriptRequest->school_detail ?? $requester?->school;

        $vars = [
            'name' => $requester?->name ?? 'Requester',
            'matric' => $school?->matric_number ?: ($requester?->matric_number ?? 'N/A'),
            'tracking_id' => $transcriptRequest->tracking_id,
            'transcript_type' => $transcriptType?->name ?? 'Transcript',
            'destination_name' => $transcriptRequest->destination_name ?? '',
            'destination_email' => $transcriptRequest->destination_email ?? '',
        ];

        $customHeader = '';
        if (! empty($transcriptType?->message_template)) {
            try {
                $customHeader = Blade::render((string) $transcriptType->message_template, $vars);
            } catch (Throwable) {
                $customHeader = (string) $transcriptType->message_template;
            }
        }

        $requestTypeLabel = (int) $transcriptRequest->request_type === RequestType::Internal->value
            ? 'Internal (within the Institution)'
            : 'External';

        $deliveryLabel = match ((int) $transcriptRequest->delivery_method) {
            DeliveryMode::Electronic->value => 'Electronic (Email)',
            DeliveryMode::Courier->value => 'Courier (Physical Delivery)',
            default => (int) $transcriptRequest->request_type === RequestType::Internal->value ? 'Internal Electronic' : '—',
        };

        $destinationParts = array_filter([
            $transcriptRequest->destination_address,
            $transcriptRequest->destination_city,
            $transcriptRequest->state?->name,
            $transcriptRequest->country?->name,
        ]);

        $currency = $transcriptRequest->currency ?: 'NGN';
        $amountPayable = number_format((float) ($transcriptRequest->amount_payable ?? 0), 2);
        $paymentStatus = $transcriptRequest->payment_status ? 'Paid' : 'Pending Payment';

        $rows = [
            'Tracking ID' => e((string) $transcriptRequest->tracking_id),
            'Requester Name' => e((string) ($requester?->name ?? 'N/A')),
            'Matric Number' => e((string) $vars['matric']),
            'Academic Programme' => e((string) ($school?->program?->name ?? 'N/A')),
            'Transcript Type' => e((string) ($transcriptType?->name ?? 'N/A')),
            'Request Scope' => e($requestTypeLabel),
            'Delivery Mode' => e($deliveryLabel),
            'Recipient / Institution' => e((string) ($transcriptRequest->destination_name ?? '—')),
            'Recipient Email' => e((string) ($transcriptRequest->destination_email ?? '—')),
            'Delivery Address' => e(! empty($destinationParts) ? implode(', ', $destinationParts) : '—'),
            'Amount Payable' => e("{$currency} {$amountPayable} ({$paymentStatus})"),
        ];

        $tableHtml = '<table style="width:100%;border-collapse:collapse;margin-top:12px;">';
        foreach ($rows as $label => $value) {
            $tableHtml .= '<tr>'
                . '<th style="text-align:left;padding:6px 10px;border:1px solid #e2e8f0;background:#f8fafc;width:32%;">' . $label . '</th>'
                . '<td style="padding:6px 10px;border:1px solid #e2e8f0;">' . $value . '</td>'
                . '</tr>';
        }
        $tableHtml .= '</table>';

        return $customHeader !== '' ? "{$customHeader}\n{$tableHtml}" : $tableHtml;
    }

    /**
     * Extract normalized tracking summary, steps, recipients, comments, replies, and actions.
     *
     * @param array<string, mixed> $memoData
     * @return array<string, mixed>
     */
    protected function extractTrackingSnapshot(array $memoData): array
    {
        return [
            'id' => $memoData['id'] ?? null,
            'subject' => $memoData['subject'] ?? null,
            'type' => $memoData['type'] ?? null,
            'priority' => $memoData['priority'] ?? 'normal',
            'draft' => (bool) ($memoData['draft'] ?? false),
            'verified' => (bool) ($memoData['verified'] ?? true),
            'tracking_summary' => is_array($memoData['tracking_summary'] ?? null) ? $memoData['tracking_summary'] : [],
            'workflow_steps' => is_array($memoData['workflow_steps'] ?? null) ? $memoData['workflow_steps'] : [],
            'recipients' => is_array($memoData['recipients'] ?? null) ? $memoData['recipients'] : [],
            'comments' => is_array($memoData['comments'] ?? null) ? $memoData['comments'] : [],
            'replies' => is_array($memoData['replies'] ?? null) ? $memoData['replies'] : [],
            'available_actions' => is_array($memoData['available_actions'] ?? null) ? $memoData['available_actions'] : [],
            'created_at' => $memoData['created_at'] ?? null,
            'updated_at' => $memoData['updated_at'] ?? null,
        ];
    }

    /**
     * Execute an authenticated JSON request against BUCOMMS API v1 with automatic token refresh on 401.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    protected function request(string $method, string $endpoint, array $payload = [], bool $retryOnUnauthorized = true): array
    {
        $token = $this->getToken();
        $url = $this->apiV1Url($endpoint);
        $timeout = (int) config('services.bucomms.timeout', 15);

        $client = Http::acceptJson()
            ->timeout($timeout)
            ->withToken($token);

        $method = strtolower($method);
        $response = match ($method) {
            'get' => $client->get($url, $payload),
            'post' => $client->post($url, $payload),
            'put' => $client->put($url, $payload),
            'patch' => $client->patch($url, $payload),
            default => throw new RuntimeException("Unsupported HTTP method [{$method}]."),
        };

        if ($response->status() === 401 && $retryOnUnauthorized) {
            $this->getToken(forceRefresh: true);

            return $this->request($method, $endpoint, $payload, false);
        }

        $json = $response->json();
        if (! $response->successful() || (is_array($json) && array_key_exists('status', $json) && $json['status'] === false)) {
            $errors = is_array($json['errors'] ?? null) ? collect($json['errors'])->flatten()->implode(' ') : '';
            $message = is_array($json)
                ? trim((string) ($json['message'] ?? 'BUCOMMS API error') . ($errors !== '' ? " ({$errors})" : ''))
                : "BUCOMMS API returned HTTP {$response->status()}";

            throw new RuntimeException($message);
        }

        return is_array($json) ? $json : [];
    }
}
