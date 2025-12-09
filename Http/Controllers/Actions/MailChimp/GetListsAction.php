<?php

namespace Modules\Integrations\Http\Controllers\Actions\MailChimp;

use Cache;
use Modules\Integrations\Http\Controllers\Actions\MailChimp\GetMailChimpConnectionAction;

class GetListsAction
{
    public function __construct()
    {
        //
    }

    public function execute()
    {
        // Get mail chimp connection
        $action = new GetMailChimpConnectionAction;
        $mc = $action->execute();

        if (!$mc) {
            return null;
        }

        // Get an array of all available lists:
        $lists = $mc->getLists();

        return $lists;
    }
}