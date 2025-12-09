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
use Uuid;
use Modules\Integrations\Models\Google\Synchronization;

class SynchronizationEvents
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

    public function synchronizationCreating(Synchronization $synchronization)
    {
        $synchronization->id = Uuid::generate(4);
        $synchronization->last_synchronized_at = now();
    }

    public function synchronizationCreated(Synchronization $synchronization)
    {
        $this->clearCaches();

        // We start the webhook (if possible) as soon
        // as the synchronization is created and
        // perform an initial synchronization.
        $synchronization->startListeningForChanges();

        $synchronization->ping();
    }

    public function synchronizationUpdated(Synchronization $synchronization)
    {
        $this->clearCaches();
    }

    public function synchronizationSaved(Synchronization $synchronization)
    {
        $this->clearCaches();
    }

    public function synchronizationDeleting(Synchronization $synchronization)
    {
        $this->clearCaches();

        // We stop the webhook (if applicable) right
        // before the synchronization is deleted.
        $synchronization->stopListeningForChanges();
    }

    public function synchronizationDeleted(Synchronization $synchronization)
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
