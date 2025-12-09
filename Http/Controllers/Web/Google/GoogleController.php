<?php

namespace Modules\Integrations\Http\Controllers\Web\Google;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers\ServiceResponse;
use Carbon\Carbon;
use Auth;
use Modules\Integrations\Services\Google\Google;
use Modules\Integrations\Models\Google\GoogleAccount;
use Modules\Integrations\Http\Controllers\Actions\Google\CreateCalendarAction;
use Modules\Integrations\Http\Controllers\Actions\Google\DeleteCalendarAction;

class GoogleController extends Controller
{
    public function __construct()
    {
        //
    }

    public function index(Request $request)
    {
        if ($request->isMethod('POST')) {
            // Search the calendar
        }else{
            // Get the google accounts
            $accounts = auth()->user()->googleAccounts;

            $blade_name = ($request->ajax() ? 'index-partial' : 'index'); // Handle Partial Return

            return view('integrations::google.'.$blade_name, compact('accounts'));
        }
    }

    // We use Laravel's automatic injections to grasp a fresh instance of the Google service by simply type-hinting it.
    public function store(Request $request, Google $google)
    {
        // TODO:
        // - Handle the OAuth process.
        // - Create a new Google Account.

        if (! $request->has('code')) {
            // Send the user to the OAuth consent screen.
            return redirect($google->createAuthUrl());
        }


        // Use the given code to authenticate the user.
        $google->authenticate($request->get('code'));
        
        // Make a call to the Google+ API to get more information on the account.
        $account = $google->service('Plus')->people->get('me');

        $google_account = auth()->user()->googleAccounts()->updateOrCreate(
            [
                // Map the account's id to the `google_id`.
                'google_id' => $account->id,
            ],
            [
                // Use the first email address as the Google account's name.
                'name' => head($account->emails)->value,
                
                // Last but not least, save the access token for later use.
                'token' => $google->getAccessToken(),
            ]
        );

        // Create 8XCRM calendar if doesn't exist
        $action = new CreateCalendarAction;
        $calendarSummary = config('integrations.google.calendar_summary');
        $timezone = config('integrations.google.timezone');
        $calendar = $action->execute($google_account, ['calendarSummary' => $calendarSummary, 'timezone' => $timezone]);

        // Return to the account page.
        return redirect()->route('integrations.google.index');
    }

    public function destroy(GoogleAccount $googleAccount, Google $google)
    {
        // Delete 8XCRM calendar if does exist
        $action = new DeleteCalendarAction;
        $calendarSummary = config('integrations.google.calendar_summary');
        $action->execute($googleAccount, ['calendarSummary' => $calendarSummary]);

        // Delete each calendar one by one to ensure model listeners are triggered.
        $googleAccount->calendars->each->delete();

        $googleAccount->delete();

        // Event though it has been deleted from our database,
        // we still have access to $googleAccount as an object in memory.
        $google->revokeToken($googleAccount->token);

        return redirect()->back();
    }
}
