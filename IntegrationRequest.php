<?php

namespace Modules\Integrations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Askedio\SoftCascade\Traits\SoftCascadeTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Hyn\Tenancy\Traits\UsesTenantConnection;
use Spatie\Activitylog\Traits\LogsActivity;
use Wildside\Userstamps\Userstamps;
use App\Language;
use App;
use Cache;
use DateTime;

class IntegrationRequest extends Model
{
    use SoftDeletes, SoftCascadeTrait, UsesTenantConnection, LogsActivity, Userstamps;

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

    protected $table = 'integration_requests';
    protected $primaryKey = 'id';
    public $timestamps = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'url', 'request_method', 'request_parameters', 'response_code', 'response', 'created_at', 'updated_at'
    ];

    protected $appends = [];

    protected $softCascade = [];

    protected $casts = [
        'request_parameters' => 'array',
        'response' => 'array',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [];

    protected $dates = ['deleted_at'];
    protected static $logAttributes = ['*'];
    protected static $logAttributesToIgnore = [];
    protected static $recordEvents = ['created', 'updated', 'deleted'];
    protected static $ignoreChangedAttributes = [];
    protected static $logOnlyDirty = true;
    protected static $logName = 'integration_request_log';

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Integration request ".$this->id." has been {$eventName}";
    }

    public static function boot()
    {
        parent::boot();

        static::created(function (IntegrationRequest $integration_request) {
            \Illuminate\Support\Facades\Event::dispatch('integration_request.created', $integration_request);
        });
        static::updated(function (IntegrationRequest $integration_request) {
            \Illuminate\Support\Facades\Event::dispatch('integration_request.updated', $integration_request);
        });
        static::saved(function (IntegrationRequest $integration_request) {
            \Illuminate\Support\Facades\Event::dispatch('integration_request.saved', $integration_request);
        });
        static::deleted(function (IntegrationRequest $integration_request) {
            \Illuminate\Support\Facades\Event::dispatch('integration_request.deleted', $integration_request);
        });
        static::restored(function (IntegrationRequest $integration_request) {
            \Illuminate\Support\Facades\Event::dispatch('integration_request.restored', $integration_request);
        });
    }
}
