<?php

namespace Modules\Integrations\Jobs\Google;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
// use Hyn\Tenancy\Queue\TenantAwareJob;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
// use Modules\Integrations\Services\Google\Google;
use Modules\Integrations\Jobs\Google\SynchronizeGoogleResource;

class SynchronizeGoogleCalendars extends SynchronizeGoogleResource implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Removing the constructor since the synchronizable argument is now given to the superclass.
    // protected $googleAccount;

    // public function __construct($googleAccount)
    // {
    //     $this->googleAccount = $googleAccount;
    // }

    // public function getGoogleService()
    // {
    //     return app(Google::class)
    //         // ->connectUsing($this->googleAccount->token)
    //         // ->connectUsing($this->synchronizable->token)
    //         ->connectWithSynchronizable($this->synchronizable)
    //         ->service('Calendar');
    // }

    public function getGoogleRequest($service, $options)
    {
        return $service->calendarList->listCalendarList($options);
    }

    public function syncItem($googleCalendar)
    {
        if ($googleCalendar->deleted) {
            // return $this->googleAccount->calendars()
            return $this->synchronizable->calendars()
                ->where('google_id', $googleCalendar->id)
                ->get()->each->delete();
        }

        // $this->googleAccount->calendars()->updateOrCreate(
        $this->synchronizable->calendars()->updateOrCreate(
            [
                'google_id' => $googleCalendar->id,
            ],
            [
                'name' => $googleCalendar->summary,
                'color' => $googleCalendar->backgroundColor,
                'timezone' => $googleCalendar->timeZone,
            ]
        );
    }

    public function dropAllSyncedItems()    
    {
        // Here we use `each->delete()` to make sure model listeners are called.
        $this->synchronizable->calendars->each->delete();   
    }
}
