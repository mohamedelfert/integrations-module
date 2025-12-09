<?php

namespace Modules\Integrations\Http\Controllers\Actions\MailChimp;

use Cache;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\GetMailChimpConnectionAction;

class GetEmailListsIDsAction
{
    public function __construct()
    {
        //
    }

    public function execute($email)
    {
        // Get mail chimp connection
        $action = new GetMailChimpConnectionAction;
        $mc = $action->execute();

        if (!$mc) {
            return null;
        }

        // Get IDs of lists a user is subscribed to:
        $lists_ids = $mc->getLists(['email' => $email, 'fields' => 'lists.id']);

        return $lists_ids;
    }
}