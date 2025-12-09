<?php

namespace Modules\Integrations\Http\Controllers\Actions\MailChimp;

use Cache;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\GetMailChimpConnectionAction;
use NZTim\Mailchimp\Exception\MailchimpBadRequestException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;

class UnsubscribeAction
{
    public function __construct()
    {
        //
    }

    public function execute($list_id, $email)
    {
        // Get mail chimp connection
        $action = new GetMailChimpConnectionAction;
        $mc = $action->execute();

        if (!$mc) {
            return null;
        }

        // Unsubscribe a member (set status to 'unsubscribed'):
        try {
            $subscription = $mc->unsubscribe($list_id, $email);
        } catch (MailchimpBadRequestException $e) {
            $errors = [];
            $errors[] = [
                'field' => 'list_id',
                'message' => $e->getMessage()
            ];
     
             throw new HttpResponseException(response()->json(['errors' => $errors
            ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY));
        }

        return $subscription;
    }
}