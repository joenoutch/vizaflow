<?php

namespace App\Observers;

use App\Models\Application;
use App\Services\ApplicationFlowService;

class ApplicationObserver
{
    public function creating(Application $application): void
    {
        if (empty($application->reference)) {
            $application->reference = app(ApplicationFlowService::class)->generateReference();
        }

        if (empty($application->status)) {
            $application->status = 'draft';
        }
    }

    public function created(Application $application): void
    {
        app(ApplicationFlowService::class)->bootstrapFlow($application);
    }
}
