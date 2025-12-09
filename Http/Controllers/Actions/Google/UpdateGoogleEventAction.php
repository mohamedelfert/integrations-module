<?php

namespace Modules\Integrations\Http\Controllers\Actions\Google;

use Modules\Integrations\Services\Google\Google;
use Google_Service_Calendar_Event;
use Modules\Calendar\Calendar;
use Carbon\Carbon;
use Modules\Integrations\Models\Google\GoogleAccount;
use Google_Service_Calendar_EventDateTime;
use Google_Service_Calendar_EventReminders;

class UpdateGoogleEventAction
{
    public function __construct()
    {
        //
    }

    public function execute($event)
    {
        // Get timezone
        $timezone = config('integrations.google.timezone');

        // Prepare the attendees
        if ($event->attendees) {
            $attendees_emails = $event->attendees->pluck('email')->toArray();
        } elseif ($event->assignees) {
            $attendees_emails = $event->assignment ? $event->assignment->assignees->pluck('email')->toArray() : array();
        } else {
            $attendees_emails = array();
        }
        $attendees = array();
        foreach ($attendees_emails as $attendee_email) {
            $attendees[] = array('email' => $attendee_email);
        }

        // Prepare dates
        if ($event->start_date) {
            try {
                $start_date = Carbon::createFromFormat('Y-m-d H:i', $event->start_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
            } catch (\InvalidArgumentException $e) {
                $start_date = Carbon::createFromFormat('Y-m-d H:i:s', $event->start_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
            }
            if ($event->end_date) {
                try {
                    $end_date = Carbon::createFromFormat('Y-m-d H:i', $event->end_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
                } catch (\InvalidArgumentException $e) {
                    $end_date = Carbon::createFromFormat('Y-m-d H:i:s', $event->end_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
                }
            } else {
                try {
                    $end_date = Carbon::createFromFormat('Y-m-d H:i', $event->start_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
                } catch (\InvalidArgumentException $e) {
                    $end_date = Carbon::createFromFormat('Y-m-d H:i:s', $event->start_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
                }
            }
        } elseif ($event->due_date) {
            try {
                $start_date = Carbon::createFromFormat('Y-m-d H:i', $event->due_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
            } catch (\InvalidArgumentException $e) {
                $start_date = Carbon::createFromFormat('Y-m-d H:i:s', $event->due_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
            }
            try {
                $end_date = Carbon::createFromFormat('Y-m-d H:i', $event->due_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
            } catch (\InvalidArgumentException $e) {
                $end_date = Carbon::createFromFormat('Y-m-d H:i:s', $event->due_date)->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
            }
        } else {
            $start_date = Carbon::now()->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
            $end_date = Carbon::now()->timezone(auth()->user()->timezone)->format('Y-m-d\TH:i:sP');
        }
        $start_date_datetime = $start_date;
        $end_date_datetime = $end_date;
        $start_date = new Google_Service_Calendar_EventDateTime();
        $start_date->setDateTime($start_date_datetime);
        $start_date->setTimeZone(auth()->user()->timezone);
        $end_date = new Google_Service_Calendar_EventDateTime();
        $end_date->setDateTime($end_date_datetime);
        $end_date->setTimeZone(auth()->user()->timezone);

        // Prepare reminders
        $reminders = new Google_Service_Calendar_EventReminders();
        $reminders->setOverrides(array(
            array('method' => 'email', 'minutes' => 24 * 60),
            array('method' => 'popup', 'minutes' => 10),
        ));
        $reminders->setUseDefault(FALSE);

        // Get the calendar
        $calendar_summary = config('integrations.google.calendar_summary');

        // Update google calendar event(s)
        $google_account_event = array();
        foreach ($event->googleEvents as $google_event_local) {
            $google_account = GoogleAccount::find($google_event_local->google_account_id);
            $service = app(Google::class)
                        ->connectUsing($google_account->token)
                        ->service('Calendar');

            // First retrieve the event from the API.
            $google_id = Calendar::where('google_account_id', $google_event_local->google_account_id)->where('name', $calendar_summary)->latest()->first()->google_id;
            try {
		        $google_event = $service->events->get($google_id, $google_event_local->google_event_id);
		        $google_event->setSummary($event->getEntityName().' - '.$event->getTitle());
		        $google_event->setLocation($event->address);
		        $google_event->setDescription($event->getDescription());
		        $google_event->setStart($start_date);
		        $google_event->setEnd($end_date);
		        $google_event->setRecurrence(array(
		            'RRULE:FREQ=DAILY;COUNT=1'
		        ));
		        $google_event->setAttendees($attendees);
		        $google_event->setReminders($reminders);

		        $google_event = $service->events->update($google_id, $google_event->getId(), $google_event);
		        $google_account_event[] = ['google_account_id' => $google_account->id, 'google_event_id' => $google_event->id];
            } catch (\Google_Service_Exception $e) {
            	// Google service exception occured
            }

            // // Print the updated date.
            // echo $updatedEvent->getUpdated();
        }

        return $google_account_event;
    }
}