<?php

namespace Modules\Integrations;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Askedio\SoftCascade\Traits\SoftCascadeTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Hyn\Tenancy\Traits\UsesTenantConnection;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Language;
use App;
use Cache;
use DateTime;

class Key extends Model
{
    use SoftDeletes, SoftCascadeTrait, UsesTenantConnection, LogsActivity;

    protected $table = 'keys';
    protected $primaryKey = 'id';
    public $timestamps = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'key', 'value', 'created_at', 'updated_at'
    ];

    protected $appends = [];

    protected $softCascade = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [];

    protected $dates = ['deleted_at', 'start', 'end'];
    protected static $logAttributes = ['*'];
    protected static $logAttributesToIgnore = [];
    protected static $recordEvents = ['created', 'updated', 'deleted'];
    protected static $ignoreChangedAttributes = [];
    protected static $logOnlyDirty = true;
    protected static $logName = 'key_log';

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Event ".$this->key." has been {$eventName}";
    }

    public static function boot()
    {
        parent::boot();

        static::created(function (Key $key) {
            \Illuminate\Support\Facades\Event::dispatch('key.created', $key);
        });
        static::updated(function (Key $key) {
            \Illuminate\Support\Facades\Event::dispatch('key.updated', $key);
        });
        static::saved(function (Key $key) {
            \Illuminate\Support\Facades\Event::dispatch('key.saved', $key);
        });
        static::deleted(function (Key $key) {
            \Illuminate\Support\Facades\Event::dispatch('key.deleted', $key);
        });
        static::restored(function (Key $key) {
            \Illuminate\Support\Facades\Event::dispatch('key.restored', $key);
        });
    }
}
