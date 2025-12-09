<?php

namespace Modules\Integrations\Http\Controllers\Web\MailChimp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers\ServiceResponse;
use Carbon\Carbon;
use Auth;
use Modules\Integrations\Http\Requests\MailChimp\GetEmailListsIDsRequest;
use Modules\Integrations\Http\Requests\MailChimp\CheckIsSubscribedToListRequest;
use Modules\Integrations\Http\Requests\MailChimp\CheckSubscriberStatusRequest;
use Modules\Integrations\Http\Requests\MailChimp\AddUpdateSubscriberRequest;
use Modules\Integrations\Http\Requests\MailChimp\UnsubscribeRequest;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\GetListsAction;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\GetEmailListsIDsAction;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\CheckIsSubscribedToListAction;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\CheckSubscriberStatusAction;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\AddUpdateSubscriberAction;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\UnsubscribeAction;

class MailChimpController extends Controller
{
    /**
     * Get lists
     *
     * @return [json] ServiceResponse object
     */
    public function getLists(Request $request, GetListsAction $action)
    {
        // Get lists
        $lists = $action->execute();

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Lists retrieved successfully';
        $resp->status = true;
        $resp->data = $lists;
        return response()->json($resp, 200);
    }

    /**
     * Get IDs of lists a user is subscribed to
     *
     * @param  [string] email
     * @return [json] ServiceResponse object
     */
    public function getEmailListsIDs(GetEmailListsIDsRequest $request, GetEmailListsIDsAction $action)
    {
        // Get lists IDs
        $lists_ids = $action->execute($request->input('email'));

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Lists IDs retrieved successfully';
        $resp->status = true;
        $resp->data = $lists_ids;
        return response()->json($resp, 200);
    }

    /**
     * Check to see if an email address is subscribed to a list
     *
     * @param  [string] list_id
     * @param  [string] email
     * @return [json] ServiceResponse object
     */
    public function checkIsSubscribedToList(CheckIsSubscribedToListRequest $request, CheckIsSubscribedToListAction $action)
    {
        // Get is subscribed
        $is_subscribed = $action->execute($request->input('list_id'), $request->input('email'));

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = $is_subscribed ? trans('integrations::mailchimp.subscribed') : trans('integrations::mailchimp.not_subscribed');
        $resp->status = true;
        $resp->data = $is_subscribed;
        return response()->json($resp, 200);
    }

    /**
     * Check the staus of a subscriber
     *
     * @param  [string] list_id
     * @param  [string] email
     * @return [json] ServiceResponse object
     */
    public function checkSubscriberStatus(CheckSubscriberStatusRequest $request, CheckSubscriberStatusAction $action)
    {
        // Get subscription status
        $subscription_status = $action->execute($request->input('list_id'), $request->input('email'));

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Subscription status retrieved successfully';
        $resp->status = true;
        $resp->data = $subscription_status;
        return response()->json($resp, 200);
    }

    /**
     * Adds/updates an existing subscriber
     *
     * @param  [string] list_id
     * @param  [string] email
     * @param  [string] FNAME
     * @param  [string] LNAME
     * @return [json] ServiceResponse object
     */
    public function addUpdateSubscriber(AddUpdateSubscriberRequest $request, AddUpdateSubscriberAction $action)
    {
        // Adds/updates an existing subscriber
        $subscription = $action->execute($request->input('list_id'), $request->input('email'), $request->except(['list_id', 'email']));

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Subscription created/updated successfully';
        $resp->status = true;
        $resp->data = $subscription;
        return response()->json($resp, 200);
    }

    /**
     * Unsubscribe a member (set status to 'unsubscribed')
     *
     * @param  [string] list_id
     * @param  [string] email
     * @return [json] ServiceResponse object
     */
    public function unsubscribe(UnsubscribeRequest $request, UnsubscribeAction $action)
    {
        // Unsubscribe a member (set status to 'unsubscribed')
        $subscription = $action->execute($request->input('list_id'), $request->input('email'));

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Unsubscribed successfully';
        $resp->status = true;
        $resp->data = $subscription;
        return response()->json($resp, 200);
    }
}
