<?php

namespace Tests\Unit;

use App\Enums\DeliveryMode;
use App\Enums\RequestType;
use App\Models\ApprovalProcess;
use App\Models\Approver;
use App\Models\Program;
use App\Models\Requester;
use App\Models\SchoolDetail;
use App\Models\TranscriptRequest;
use App\Models\TranscriptType;
use App\Observers\TranscriptRequestObserver;
use App\Services\BucommsService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BucommsIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        Config::set('services.bucomms', [
            'base_url' => 'http://bics.test/api/',
            'auth_url' => null,
            'email' => 'portal@babcock.edu.ng',
            'password' => 'secret-password',
            'device_name' => 'transcript-portal',
            'office_position_id' => null,
            'memo_template_id' => null,
            'default_to' => null,
            'priority' => 'normal',
            'timeout' => 10,
            'status_cache_ttl' => 30,
        ]);
    }

    public function test_url_normalization_supports_root_legacy_api_and_v1_urls(): void
    {
        $service = app(BucommsService::class);

        Config::set('services.bucomms.base_url', 'http://localhost:8150');
        $this->assertSame('http://localhost:8150', $service->resolveRootUrl());
        $this->assertSame('http://localhost:8150/api/v1/auth/login', $service->authUrl());
        $this->assertSame('http://localhost:8150/api/v1/memos', $service->apiV1Url('memos'));

        Config::set('services.bucomms.base_url', 'http://localhost:8150/api/');
        $this->assertSame('http://localhost:8150', $service->resolveRootUrl());
        $this->assertSame('http://localhost:8150/api/v1/memos/abc/status', $service->apiV1Url('memos/abc/status'));

        Config::set('services.bucomms.base_url', 'http://localhost:8150/api/v1/');
        $this->assertSame('http://localhost:8150', $service->resolveRootUrl());
        $this->assertSame('http://localhost:8150/api/v1/office-positions', $service->apiV1Url('office-positions'));
    }

    public function test_build_memo_payload_routes_through_and_to_in_numeric_order_and_skips_inactive(): void
    {
        $service = app(BucommsService::class);
        $transcriptRequest = $this->makeTranscriptRequestWithApprovers([
            ['order' => '10', 'office_position_id' => 30, 'active' => true],
            ['order' => '2', 'office_position_id' => 20, 'active' => true],
            ['order' => '1', 'office_position_id' => 10, 'active' => true],
            ['order' => '5', 'office_position_id' => 99, 'active' => false],
        ]);

        $payload = $service->buildMemoPayload($transcriptRequest);

        $this->assertNotNull($payload);
        $this->assertFalse($payload['direct']);
        $this->assertTrue($payload['personal_capacity']);
        $this->assertSame(['App\\Models\\OfficePosition:30'], $payload['to']);
        $this->assertSame([
            'App\\Models\\OfficePosition:10',
            'App\\Models\\OfficePosition:20',
        ], $payload['through']);
        $this->assertStringContainsString('TRF-0042-TEST', $payload['subject']);
        $this->assertStringContainsString('Ada', $payload['body']);
        $this->assertStringContainsString('18/0042', $payload['body']);
        $this->assertStringContainsString('B.Sc. Computer Science', $payload['body']);
    }

    public function test_build_memo_payload_handles_single_approver_as_direct_or_template_workflow(): void
    {
        $service = app(BucommsService::class);
        $transcriptRequest = $this->makeTranscriptRequestWithApprovers([
            ['order' => '1', 'office_position_id' => 44, 'active' => true],
        ]);

        $payload = $service->buildMemoPayload($transcriptRequest);

        $this->assertNotNull($payload);
        $this->assertTrue($payload['direct']);
        $this->assertSame(['App\\Models\\OfficePosition:44'], $payload['to']);
        $this->assertArrayNotHasKey('through', $payload);

        $transcriptRequest->transcript_type->bucomms_template_id = 7;
        $templatePayload = $service->buildMemoPayload($transcriptRequest);

        $this->assertFalse($templatePayload['direct']);
        $this->assertSame(7, $templatePayload['memo_template_id']);
    }

    public function test_observer_dispatches_new_transcript_request_and_records_bics_tracking_snapshot(): void
    {
        $memoUuid = '9d9b1234-5678-4abc-9def-111122223333';

        Http::fake([
            'http://bics.test/api/v1/auth/login' => Http::response([
                'status' => true,
                'token' => 'sanctum-token-1',
                'token_type' => 'Bearer',
            ], 200),
            'http://bics.test/api/v1/memos' => Http::response([
                'status' => true,
                'message' => 'Communication dispatched successfully.',
                'data' => [
                    'id' => $memoUuid,
                    'subject' => 'Transcript Request [TRF-0042-TEST] - Ada, Lovelace (18/0042)',
                    'type' => 'workflow',
                    'priority' => 'normal',
                    'draft' => false,
                    'verified' => true,
                    'tracking_summary' => [
                        'overall_status' => 'in_progress',
                        'status_label' => 'In Approval Workflow',
                        'is_completed' => false,
                        'has_process_flow' => true,
                        'has_reached_final_recipient' => false,
                        'progress' => [
                            'total_steps' => 2,
                            'approved_steps' => 0,
                            'declined_steps' => 0,
                            'pending_steps' => 2,
                            'percent' => 0,
                        ],
                    ],
                    'workflow_steps' => [
                        [
                            'order' => 1,
                            'approver_name' => 'HOD Computer Science',
                            'status' => 0,
                            'status_label' => 'Pending',
                            'is_current' => true,
                        ],
                        [
                            'order' => 2,
                            'approver_name' => 'Dean SAT',
                            'status' => 0,
                            'status_label' => 'Pending',
                            'is_current' => false,
                        ],
                    ],
                    'recipients' => [
                        'to' => [['name' => 'University Registrar', 'read' => false, 'visible' => false]],
                    ],
                    'comments' => [],
                    'replies' => [],
                    'available_actions' => [],
                ],
            ], 201),
        ]);

        $transcriptRequest = $this->makeTranscriptRequestWithApprovers([
            ['order' => '1', 'office_position_id' => 10, 'active' => true],
            ['order' => '2', 'office_position_id' => 20, 'active' => true],
            ['order' => '3', 'office_position_id' => 30, 'active' => true],
        ]);

        app(TranscriptRequestObserver::class)->created($transcriptRequest);

        $this->assertSame($memoUuid, $transcriptRequest->bucomms_memo_id);
        $this->assertSame('TRF-0042-TEST', $transcriptRequest->tracking_id);
        $this->assertSame('in_progress', $transcriptRequest->bucomms_status);
        $this->assertSame('In Approval Workflow', $transcriptRequest->bucomms_status_label);
        $this->assertNull($transcriptRequest->bucomms_sync_error);
        $this->assertNotNull($transcriptRequest->bucomms_synced_at);
        $this->assertCount(2, $transcriptRequest->bucomms_tracking_data['workflow_steps']);

        Http::assertSent(function (HttpClientRequest $request): bool {
            if ($request->url() !== 'http://bics.test/api/v1/memos') {
                return false;
            }

            return $request->hasHeader('Authorization', 'Bearer sanctum-token-1')
                && $request['to'] === ['App\\Models\\OfficePosition:30']
                && $request['through'] === ['App\\Models\\OfficePosition:10', 'App\\Models\\OfficePosition:20'];
        });
    }

    public function test_sync_memo_tracking_fetches_actions_comments_and_replies_and_refreshes_expired_token(): void
    {
        $memoUuid = '9d9b1234-5678-4abc-9def-444455556666';
        Cache::put('bucomms_token_' . md5('http://bics.test/api/v1/auth/login|portal@babcock.edu.ng'), 'stale-token', 60);

        $memoCalls = 0;
        Http::fake([
            'http://bics.test/api/v1/auth/login' => Http::response([
                'status' => true,
                'token' => 'fresh-token-2',
            ], 200),
            "http://bics.test/api/v1/memos/{$memoUuid}" => function () use (&$memoCalls, $memoUuid) {
                $memoCalls++;
                if ($memoCalls === 1) {
                    return Http::response(['message' => 'Unauthenticated.'], 401);
                }

                return Http::response([
                    'status' => true,
                    'data' => [
                        'id' => $memoUuid,
                        'subject' => 'Transcript Request',
                        'type' => 'workflow',
                        'priority' => 'normal',
                        'draft' => false,
                        'verified' => true,
                        'tracking_summary' => [
                            'overall_status' => 'completed',
                            'status_label' => 'Approved & Delivered',
                            'is_completed' => true,
                            'has_process_flow' => true,
                            'has_reached_final_recipient' => true,
                            'progress' => [
                                'total_steps' => 1,
                                'approved_steps' => 1,
                                'declined_steps' => 0,
                                'pending_steps' => 0,
                                'percent' => 100,
                            ],
                        ],
                        'workflow_steps' => [
                            [
                                'order' => 1,
                                'approver_name' => 'HOD Computer Science',
                                'status' => 1,
                                'status_label' => 'Approved',
                                'is_current' => false,
                                'action_by_user' => ['id' => 5, 'name' => 'Dr. Smith', 'email' => 'smith@babcock.edu.ng'],
                                'date_approved' => '2026-12-08T12:00:00+00:00',
                            ],
                        ],
                        'recipients' => [
                            'to' => [['name' => 'Registrar', 'read' => true, 'visible' => true]],
                        ],
                        'comments' => [
                            ['id' => 11, 'author_name' => 'Dr. Smith', 'comment' => 'Cleared academically.', 'view_status' => 0, 'view_status_label' => 'General'],
                        ],
                        'replies' => [
                            ['id' => 22, 'message' => 'Received at Registry for dispatch.', 'created_at' => '2026-12-08T12:30:00+00:00'],
                        ],
                        'available_actions' => ['can_reply' => true],
                    ],
                ], 200);
            },
        ]);

        $transcriptRequest = $this->makeTranscriptRequestWithApprovers([]);
        $transcriptRequest->bucomms_memo_id = $memoUuid;

        $snapshot = app(BucommsService::class)->syncMemoTracking($transcriptRequest, force: true);

        $this->assertNotNull($snapshot);
        $this->assertSame(2, $memoCalls);
        $this->assertSame('completed', $transcriptRequest->bucomms_status);
        $this->assertSame('Approved & Delivered', $transcriptRequest->bucomms_status_label);
        $this->assertSame('Cleared academically.', $snapshot['comments'][0]['comment']);
        $this->assertSame('Received at Registry for dispatch.', $snapshot['replies'][0]['message']);
    }

    public function test_legacy_uuid_in_tracking_id_resolves_as_bucomms_memo_id(): void
    {
        $request = new TranscriptRequest(['tracking_id' => '9d9b1234-5678-4abc-9def-999988887777']);
        $this->assertSame('9d9b1234-5678-4abc-9def-999988887777', $request->resolvedBucommsMemoId());

        $trfRequest = new TranscriptRequest(['tracking_id' => 'TRF-0042-261208']);
        $this->assertNull($trfRequest->resolvedBucommsMemoId());

        $trfRequest->bucomms_memo_id = '9d9b1234-5678-4abc-9def-000011112222';
        $this->assertSame('9d9b1234-5678-4abc-9def-000011112222', $trfRequest->resolvedBucommsMemoId());
    }

    public function test_reply_and_comment_endpoints_update_tracking_snapshot(): void
    {
        $memoUuid = '9d9b1234-5678-4abc-9def-777766665555';

        Http::fake([
            'http://bics.test/api/v1/auth/login' => Http::response(['status' => true, 'token' => 'tok-1'], 200),
            "http://bics.test/api/v1/memos/{$memoUuid}/comments" => Http::response([
                'status' => true,
                'message' => 'Comment added successfully.',
                'data' => [
                    'id' => $memoUuid,
                    'tracking_summary' => ['overall_status' => 'in_progress', 'status_label' => 'In Approval Workflow'],
                    'comments' => [['id' => 1, 'comment' => 'Transcript fee verified.']],
                ],
            ], 200),
            "http://bics.test/api/v1/memos/{$memoUuid}/reply" => Http::response([
                'status' => true,
                'message' => 'Reply sent successfully.',
                'data' => [
                    'id' => $memoUuid,
                    'tracking_summary' => ['overall_status' => 'completed', 'status_label' => 'Approved & Delivered'],
                    'replies' => [['id' => 2, 'message' => 'Dispatched via DHL.']],
                ],
            ], 201),
        ]);

        $transcriptRequest = $this->makeTranscriptRequestWithApprovers([]);
        $transcriptRequest->bucomms_memo_id = $memoUuid;

        $service = app(BucommsService::class);
        $commentResp = $service->addComment($transcriptRequest, 'Transcript fee verified.');
        $this->assertTrue($commentResp['status']);
        $this->assertSame('Transcript fee verified.', $transcriptRequest->bucomms_tracking_data['comments'][0]['comment']);

        $replyResp = $service->replyToMemo($transcriptRequest, 'Dispatched via DHL.');
        $this->assertTrue($replyResp['status']);
        $this->assertSame('completed', $transcriptRequest->bucomms_status);
        $this->assertSame('Dispatched via DHL.', $transcriptRequest->bucomms_tracking_data['replies'][0]['message']);
    }

    public function test_portal_and_public_track_views_render_bics_workflow_steps(): void
    {
        $transcriptRequest = $this->makeTranscriptRequestWithApprovers([]);
        $transcriptRequest->id = 'req-uuid-1';
        $transcriptRequest->created_at = now();
        $transcriptRequest->bucomms_status = 'in_progress';
        $transcriptRequest->bucomms_status_label = 'In Approval Workflow';

        $bucommsTracking = [
            'tracking_summary' => [
                'overall_status' => 'in_progress',
                'status_label' => 'In Approval Workflow',
                'is_completed' => false,
                'progress' => ['total_steps' => 2, 'approved_steps' => 1, 'percent' => 50],
                'delivery' => ['total_recipients' => 1, 'read_count' => 0],
            ],
            'workflow_steps' => [
                ['approver_name' => 'HOD Computer Science', 'status' => 1, 'status_label' => 'Approved', 'date_approved' => '2026-12-08T10:00:00Z'],
                ['approver_name' => 'Dean SAT', 'status' => 0, 'status_label' => 'Pending', 'is_current' => true],
            ],
        ];

        $trackHtml = view('front.track', [
            'trackingId' => 'TRF-0042-TEST',
            'transcriptRequest' => $transcriptRequest,
            'bucommsTracking' => $bucommsTracking,
        ])->render();

        $this->assertStringContainsString('In Approval Workflow', $trackHtml);
        $this->assertStringContainsString('HOD Computer Science', $trackHtml);
        $this->assertStringContainsString('Dean SAT', $trackHtml);

        $portalHtml = view('portal.requests.partials.bucomms-tracking', [
            'bucommsSteps' => $bucommsTracking['workflow_steps'],
            'bucommsTracking' => $bucommsTracking,
        ])->render();

        $this->assertStringContainsString('Internal Approval Workflow (BUCOMMS)', $portalHtml);
        $this->assertStringContainsString('50%', $portalHtml);
        $this->assertStringContainsString('Currently reviewing', $portalHtml);
    }

    /**
     * @param array<int, array{order: string, office_position_id: int, active: bool}> $stepsConfig
     */
    private function makeTranscriptRequestWithApprovers(array $stepsConfig): TranscriptRequest
    {
        $processes = new EloquentCollection();
        foreach ($stepsConfig as $idx => $cfg) {
            $approver = new Approver([
                'name' => 'Approver ' . ($idx + 1),
                'office_position_id' => $cfg['office_position_id'],
                'active' => $cfg['active'],
            ]);
            $process = new ApprovalProcess(['order' => $cfg['order']]);
            $process->setRelation('approver', $approver);
            $processes->add($process);
        }

        $transcriptType = new TranscriptType([
            'name' => 'Official Undergraduate Transcript',
            'message_template' => 'Request by {{ $name }} ({{ $matric }})',
        ]);
        $transcriptType->setRelation('approval_process', $processes);

        $program = new Program(['name' => 'B.Sc. Computer Science']);
        $school = new SchoolDetail(['matric_number' => '18/0042', 'graduation_status' => true]);
        $school->setRelation('program', $program);

        $requester = new Requester([
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'matric_number' => '18/0042',
            'email' => 'ada@example.com',
        ]);
        $requester->setRelation('school', $school);

        $transcriptRequest = new class extends TranscriptRequest {
            public $exists = true;

            public function saveQuietly(array $options = []): bool
            {
                $this->syncOriginal();

                return true;
            }
        };

        $transcriptRequest->forceFill([
            'id' => 'uuid-test-request-1',
            'tracking_id' => 'TRF-0042-TEST',
            'request_type' => RequestType::External->value,
            'delivery_method' => DeliveryMode::Electronic->value,
            'destination_name' => 'MIT Admissions',
            'destination_email' => 'admissions@mit.edu',
            'currency' => 'NGN',
            'amount_payable' => 25000,
            'payment_status' => false,
        ]);

        $transcriptRequest->setRelation('transcript_type', $transcriptType);
        $transcriptRequest->setRelation('requester', $requester);
        $transcriptRequest->setRelation('school_detail', $school);
        $transcriptRequest->setRelation('country', null);
        $transcriptRequest->setRelation('state', null);

        return $transcriptRequest;
    }
}
