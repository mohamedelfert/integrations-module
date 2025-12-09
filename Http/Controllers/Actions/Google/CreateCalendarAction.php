<?php

namespace Modules\Integrations\Http\Controllers\Actions\Google;
use Modules\Integrations\Services\Google\Google;
use Modules\Integrations\Models\Google\GoogleAccount;
use Google_Service_Calendar_Calendar;

class CreateCalendarAction
{
    public function __construct()
    {
        //
    }

    public function execute(GoogleAccount $google_account, array $data)
    {
        // Create the calendar
        $calendar = new Google_Service_Calendar_Calendar();
        $calendar->setSummary($data['calendarSummary']);
        // $calendar->setTimeZone($data['timezone']);
        $calendar->setTimeZone(auth()->user()->timezone);
        $service = app(Google::class)
                    ->connectUsing($google_account->token)
                    ->service('Calendar');
        $googleCalendar = $service->calendars->insert($calendar);

        $google_account->calendars()->updateOrCreate(
            [
                'google_id' => $googleCalendar->id,
            ],
            [
                'name' => $googleCalendar->summary,
                'color' => $googleCalendar->backgroundColor,
                'timezone' => $googleCalendar->timeZone,
            ]
        );

        // Return the response
        return $googleCalendar;
    }
}