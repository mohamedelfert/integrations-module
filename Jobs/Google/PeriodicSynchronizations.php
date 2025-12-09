<?php

namespace Modules\Integrations\Jobs\Google;

use Modules\Integrations\Models\Google\Synchronization;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
// use Hyn\Tenancy\Queue\TenantAwareJob;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;

class PeriodicSynchronizations implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        // The synchronizations associated with resources that do not support webhook notifications
        // will now have an empty resource_id and expired_at.
        // Thus, we need to update our scheduled PeriodicSynchronizations job to only ping() the
        // synchronizations without a resource_id.

        // Synchronization::get()->each->ping();
        Synchronization::whereNull('resource_id')->get()->each->ping();
    }
}