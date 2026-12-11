<?php

namespace App\Observers;

use App\Models\TranscriptRequest;
use App\Services\BucommsService;

class TranscriptRequestObserver
{
    public function __construct(
        private readonly BucommsService $bucommsService,
    ) {
    }

    public function created(TranscriptRequest $transcriptRequest): void
    {
        if ($transcriptRequest->resolvedBucommsMemoId() !== null) {
            return;
        }

        if (! $this->bucommsService->isConfigured()) {
            return;
        }

        $this->bucommsService->dispatchForTranscriptRequest($transcriptRequest);
    }
}
