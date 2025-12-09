<?php

namespace Modules\Integrations\Http\Controllers\Actions\Google;
use Modules\Integrations\Services\Google\Google;
use Modules\Integrations\Models\Google\GoogleAccount;
use Modules\Calendar\Calendar;

class DeleteCalendarAction
{
    public function __construct()
    {
        //
    }

    public function execute(GoogleAccount $google_account, array $data)
    {
        // Delete the calendar
        $service = app(Google::class)
                    ->connectUsing($google_account->token)
                    ->service('Calendar');

        // Get the calendar google id
        $calendar = Calendar::where('name', $data['calendarSummary'])->where('google_account_id', $google_account->id)->latest()->first();

        // Delete the calendar if exists
        if ($calendar) {
            $service->calendars->delete($calendar->google_id);
        }

        // Return the response
        return null;
    }
}