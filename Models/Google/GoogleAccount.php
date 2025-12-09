<?php

namespace Modules\Integrations\Models\Google;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Askedio\SoftCascade\Traits\SoftCascadeTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Hyn\Tenancy\Traits\UsesTenantConnection;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Support\Facades\Event;
use Modules\Integrations\Models\Google\GoogleAccount;
use Cache;
use Modules\Integrations\Jobs\Google\SynchronizeGoogleCalendars;
use Modules\Integrations\Concerns\Google\Synchronizable;
use Modules\Integrations\Jobs\Google\WatchGoogleCalendars;
use Wildside\Userstamps\Userstamps;

class GoogleAccount extends Model
{
    use SoftDeletes, SoftCascadeTrait, UsesTenantConnection, LogsActivity, Synchronizable, Userstamps;

    const CREATED_BY = 'created_by';
    const UPDATED_BY = 'updated_by';
    const DELETED_BY = 'deleted_by';

    /**
     * Get the class being used to provide a User.
     *
     * @return string
     */
    protected function getUserClass()
    {
        return "App\User";
    }

    protected $table = 'google_accounts';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'id', 'user_id', 'google_id', 'name', 'token', 'created_at', 'updated_at'
    ];
    protected $softCascade = ['calendars', 'googleEvents'];
    protected $dates = ['deleted_at'];
    protected $casts = ['token' => 'json'];
    protected static $logAttributes = ['*'];
    protected static $logAttributesToIgnore = [];
    protected static $recordEvents = ['created', 'updated', 'deleted'];
    protected static $ignoreChangedAttributes = [];
    protected static $logOnlyDirty = true;
    protected static $logName = 'google_account_log';

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Google account ".$this->name." has been {$eventName}";
    }

    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }

    // Delegated the SynchronizeGoogleCalendars responsibility to the Synchronization model
    public function synchronize()
    {
        SynchronizeGoogleCalendars::dispatch($this);
    }

    public function watch()
    {
        WatchGoogleCalendars::dispatch($this);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function (GoogleAccount $google_account) {
            Event::dispatch('google_account.created', $google_account);
        });
        static::updated(function (GoogleAccount $google_account) {
            Event::dispatch('google_account.updated', $google_account);
        });
        static::saved(function (GoogleAccount $google_account) {
            Event::dispatch('google_account.saved', $google_account);
        });
        static::deleted(function (GoogleAccount $google_account) {
            Event::dispatch('google_account.deleted', $google_account);
        });
        static::restored(function (GoogleAccount $google_account) {
            Event::dispatch('google_account.restored', $google_account);
        });
    }

    /*************************************************************************
     * Modules
     *************************************************************************/

    public function calendars()
    {
        return $this->hasMany(\Modules\Calendar\Calendar::class);
    }

    public function googleEvents()
    {
        return $this->hasMany(\Modules\Calendar\GoogleEvent::class, 'google_account_id', 'id');
    }
}
