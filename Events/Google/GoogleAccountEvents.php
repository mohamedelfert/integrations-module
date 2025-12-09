<?php

namespace Modules\Integrations\Events\Google;

use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Cache;
use Modules\Integrations\Models\Google\GoogleAccount;
use Modules\Integrations\Jobs\Google\SynchronizeGoogleCalendars;

class GoogleAccountEvents
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    private function clearCaches()
    {
        //
    }

    public function googleAccountCreated(GoogleAccount $google_account)
    {
        $this->clearCaches();
        // Replaced by synchronize function
        // SynchronizeGoogleCalendars::dispatch($google_account);
    }

    public function googleAccountUpdated(GoogleAccount $google_account)
    {
        $this->clearCaches();
    }

    public function googleAccountSaved(GoogleAccount $google_account)
    {
        $this->clearCaches();
    }

    public function googleAccountDeleted(GoogleAccount $google_account)
    {
        $this->clearCaches();
        if ($google_account->synchronization) {
            $google_account->synchronization->delete();
        }
    }

    public function googleAccountRestored(GoogleAccount $google_account)
    {
        $this->clearCaches();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
