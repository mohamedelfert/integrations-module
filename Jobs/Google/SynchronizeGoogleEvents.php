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
use Carbon\Carbon;
use Modules\Integrations\Jobs\Google\SynchronizeGoogleResource;

class SynchronizeGoogleEvents extends SynchronizeGoogleResource implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
 
    // Removing the constructor since the synchronizable argument is now given to the superclass.
    // protected $calendar;

    // public function __construct($calendar)
    // {
    //     $this->calendar = $calendar;
    // }

    // public function getGoogleService()
    // {
    //     return app(Google::class)
    //         // We access the token through the `googleAccount` relationship.
    //         // ->connectUsing($this->calendar->googleAccount->token)
    //         // ->connectUsing($this->synchronizable->googleAccount->token)
    //         ->connectWithSynchronizable($this->synchronizable)
    //         ->service('Calendar');
    // }

    public function getGoogleRequest($service, $options)
    {
        return $service->events->listEvents(
            // We provide the Google ID of the calendar from which we want the events.
            // $this->calendar->google_id, $options
            $this->synchronizable->google_id, $options
        );
    }

    public function syncItem($googleEvent)
    {
        // A Google event has been deleted if its status is `cancelled`.
        if ($googleEvent->status === 'cancelled') {
            // return $this->calendar->events()
            return $this->synchronizable->calendarEvents()
                ->where('google_id', $googleEvent->id)
                ->delete();
        }

        // $this->calendar->calendarEvents()->updateOrCreate(
        $this->synchronizable->calendarEvents()->updateOrCreate(
            [
                'google_id' => $googleEvent->id,
            ],
            [
                'name' => $googleEvent->summary,
                'description' => $googleEvent->description,
                'allday' => $this->isAllDayEvent($googleEvent), 
                'started_at' => $this->parseDatetime($googleEvent->start), 
                'ended_at' => $this->parseDatetime($googleEvent->end), 
            ]
        );
    }

    public function dropAllSyncedItems()    
    {   
        $this->synchronizable->calendarEvents()->delete();  
    }

    protected function isAllDayEvent($googleEvent)
    {
        return ! $googleEvent->start->dateTime && ! $googleEvent->end->dateTime;
    }
    protected function parseDatetime($googleDatetime)
    {
        $rawDatetime = $googleDatetime->dateTime ?: $googleDatetime->date;

        return Carbon::parse($rawDatetime)->setTimezone('UTC');
    }
}
