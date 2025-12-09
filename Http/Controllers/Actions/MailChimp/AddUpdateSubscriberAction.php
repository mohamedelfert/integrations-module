<?php

namespace Modules\Integrations\Http\Controllers\Actions\MailChimp;

use Cache;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\GetMailChimpConnectionAction;
use NZTim\Mailchimp\Exception\MailchimpBadRequestException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;

class AddUpdateSubscriberAction
{
    public function __construct()
    {
        //
    }

    public function execute($list_id, $email, $merge)
    {
        // Get mail chimp connection
        $action = new GetMailChimpConnectionAction;
        $mc = $action->execute();

        if (!$mc) {
            return null;
        }

        // Adds/updates an existing subscriber:
        // Use $confirm = false to skip double-opt-in if you already have permission.
        // This method will update an existing subscriber and will not ask an existing subscriber to re-confirm.
        try {
            $subscription = $mc->subscribe($list_id, $email, $merge = [], $confirm = true);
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