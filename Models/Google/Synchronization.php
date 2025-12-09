<?php

namespace Modules\Integrations\Models\Google;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Hyn\Tenancy\Traits\UsesTenantConnection;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Support\Facades\Event;
use Modules\Integrations\Models\Google\Synchronization;
use Cache;
use Google_Service_Calendar_Channel;
use Uuid;

class Synchronization extends Model
{
    use UsesTenantConnection, LogsActivity;

    protected $table = 'synchronizations';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'id', 'synchronizable_type', 'synchronizable_id', 'token', 'last_synchronized_at', 'resource_id', 'expired_at', 'created_at', 'updated_at'
    ];
    protected $dates = [];
    protected $casts = [
        'last_synchronized_at' => 'datetime',
        'expired_at' => 'datetime'
    ];
    protected static $logAttributes = ['*'];
    protected static $logAttributesToIgnore = [];
    protected static $recordEvents = [];
    protected static $ignoreChangedAttributes = [];
    protected static $logOnlyDirty = true;
    protected static $logName = 'synchronization_log';

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Synchronization ".$this->token." has been {$eventName}";
    }

    // Ask the synchronizable to dispatch the relevant job.
    public function ping()
    {
        return $this->synchronizable->synchronize();
    }

    // Create a polymorphic relationship to Google accounts and Calendars.
    public function synchronizable()
    {
        return $this->morphTo();
    }

    public function asGoogleChannel()
    {
        return tap(new Google_Service_Calendar_Channel(), function ($channel) {
            $channel->setId($this->id);
            $channel->setResourceId($this->resource_id);
            $channel->setType('web_hook');
            // $channel->setAddress(config('integrations.google.webhook_uri'));
            $channel->setAddress('https://'.request()->getHttpHost()."/integrations/google/webhook");
        });
    }

    public function startListeningForChanges()
    {
        return $this->synchronizable->watch();
    }

    public function stopListeningForChanges()
    {
        // If resource_id is null then the synchronization
        // does not have an associated Google Channel and
        // therefore there is nothing to stop at this point.
        if (! $this->resource_id) {
            return;
        }

        $this->synchronizable
            ->getGoogleService('Calendar')
            ->channels->stop($this->asGoogleChannel());
    }

    public function refreshWebhook()
    {
        $this->stopListeningForChanges();

        // Update the UUID since the previous one has 
        // already been associated to a Google Channel.
        $this->id = Uuid::generate(4);
        $this->save();

        $this->startListeningForChanges();

        return $this;
    }

    // Add global model listeners
    public static function boot()
    {
        parent::boot();

        // Before creating a new synchronization,
        // ensure the UUID and the `last_synchronized_at` are set.
        static::creating(function (Synchronization $synchronization) {
            Event::dispatch('synchronization.creating', $synchronization);
        });
        // Initial ping.
        static::created(function (Synchronization $synchronization) {
            Event::dispatch('synchronization.created', $synchronization);
        });
        static::updated(function (Synchronization $synchronization) {
            Event::dispatch('synchronization.updated', $synchronization);
        });
        static::saved(function (Synchronization $synchronization) {
            Event::dispatch('synchronization.saved', $synchronization);
        });
        static::deleting(function (Synchronization $synchronization) {
            Event::dispatch('synchronization.deleting', $synchronization);
        });
        static::deleted(function (Synchronization $synchronization) {
            Event::dispatch('synchronization.deleted', $synchronization);
        });
    }
}
