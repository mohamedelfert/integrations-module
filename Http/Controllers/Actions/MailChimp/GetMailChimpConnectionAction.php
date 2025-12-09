<?php

namespace Modules\Integrations\Http\Controllers\Actions\MailChimp;

use Cache;
use NZTim\Mailchimp\Mailchimp;
use Modules\Integrations\Key;

class GetMailChimpConnectionAction
{
    public function __construct()
    {
        //
    }

    public function execute()
    {
        $key = Key::where('key', 'MC_KEY')->first();

        if (!$key) {
            return null;
        }

        $apikey = $key->value;

        $mc = new Mailchimp($apikey);

        return $mc;
    }
}