<?php

namespace Modules\Integrations\Http\Controllers\Actions\Google;

use Modules\Integrations\Services\Google\Google;
use Google_Service_Calendar_Event;
use Modules\Calendar\Calendar;
use Carbon\Carbon;
use Google_Service_Exception;

class CreateGoogleEventAction
{
    public function __construct()
    {
        //
    }

    public function execute($event)
    {
        // Create google calendar event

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

        // Create the calendar event
        $google_event = new Google_Service_Calendar_Event(array(
          'summary' => $event->getEntityName().' - '.$event->getTitle(),
          // 'location' => $event->address.($event->getMainPhone() ? ' - '.$event->getMainPhone() : ''),
          'location' => $event->address,
          'description' => $event->getDescription(),
          'start' => array(
            'dateTime' => $start_date,
            'timeZone' => auth()->user()->timezone,
          ),
          'end' => array(
            'dateTime' => $end_date,
            'timeZone' => auth()->user()->timezone,
          ),
          'recurrence' => array(
            'RRULE:FREQ=DAILY;COUNT=1'
          ),
          'attendees' => $attendees,
          'reminders' => array(
            'useDefault' => FALSE,
            'overrides' => array(
              array('method' => 'email', 'minutes' => 24 * 60),
              array('method' => 'popup', 'minutes' => 10),
            ),
          ),
        ));

        // Get the calendar
        $calendar_summary = config('integrations.google.calendar_summary');

        // Store the new google event in each attendee google account
        if ($event->attendees) {
            $users = $event->attendees;
        } elseif ($event->assignees) {
            $users = $event->assignment ? $event->assignment->assignees : array(auth()->user());
        } else {
            $users = array(auth()->user());
        }
        $google_account_event = array();
        foreach ($users as $user) {        
            $google_accounts = $user->googleAccounts;
            foreach ($google_accounts as $google_account) {        
                // Get the calendar google id
                $calendar = Calendar::where('name', $calendar_summary)->where('google_account_id', $google_account->id)->latest()->first();

                if ($calendar) {
                    try {
                        $service = app(Google::class)
                                    ->connectUsing($google_account->token)
                                    ->service('Calendar');
                        $google_event = $service->events->insert($calendar->google_id, $google_event);
                        $google_account_event[] = ['google_account_id' => $google_account->id, 'google_event_id' => $google_event->id];
                    } catch (Google_Service_Exception $e) {
                        //
                    }

                }
            }
        }

        return $google_account_event;
    }
}