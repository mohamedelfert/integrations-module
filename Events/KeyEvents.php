<?php

namespace Modules\Integrations\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Modules\Integrations\Key;
use Cache;
use App, Auth;
use LaravelLocalization;
use App\Group;

class KeyEvents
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

    private function clearCaches(Key $key)
    {
        $supported_locales = LaravelLocalization::getSupportedLocales();
        $group_ids = Group::pluck('id')->toArray();

        foreach ($supported_locales as $key => $supported_locale) {
            foreach ($group_ids as $group_id) {
                // Clear cached keys
                Cache::forget('integrations_module_keys_'.$key.'_group_'.$group_id);
            }
        }
    }

    public function keyCreated(Key $key)
    {
        $this->clearCaches($key);
    }

    public function keyUpdated(Key $key)
    {
        $this->clearCaches($key);
    }

    public function keySaved(Key $key)
    {
        $this->clearCaches($key);
    }

    public function keyDeleted(Key $key)
    {
        $this->clearCaches($key);
    }

    public function keyRestored(Key $key)
    {
        $this->clearCaches($key);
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
