<?php

namespace Modules\Integrations\Http\Controllers\Actions\Google;

use Modules\Integrations\Services\Google\Google;
use Google_Service_Calendar_Event;
use Modules\Calendar\Calendar;
use Carbon\Carbon;
use Modules\Integrations\Models\Google\GoogleAccount;

class DeleteGoogleEventAction
{
    public function __construct()
    {
        //
    }

    public function execute($event)
    {
        // Get the calendar
        $calendar_summary = config('integrations.google.calendar_summary');

        // Delete google calendar event(s)
        $google_account_event = array();
        foreach ($event->googleEvents as $google_event_local) {
            $google_account = GoogleAccount::find($google_event_local->google_account_id);
            $service = app(Google::class)
                        ->connectUsing($google_account->token)
                        ->service('Calendar');

            // First delete the event from the API.
            $google_id = Calendar::where('google_account_id', $google_event_local->google_account_id)->where('name', $calendar_summary)->first()->google_id;
            $service->events->delete($google_id, $google_event_local->google_event_id);

            // Delete local google event
            $google_event_local->delete();
        }

        return null;
    }
}