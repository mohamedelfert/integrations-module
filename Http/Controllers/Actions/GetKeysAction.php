<?php

namespace Modules\Integrations\Http\Controllers\Actions;

use Cache;
use Modules\Integrations\Key;
use Modules\Integrations\Http\Resources\KeyResource;
use App, Auth;

class GetKeysAction
{
    public function __construct()
    {
        //
    }

    public function execute()
    {
        return Cache::rememberForever('integrations_module_keys_'.App::getLocale().'_group_'.Auth::user()->group_id, function() {
            $array = array();
            $keys = Key::all();

            // Transform the keys
            $keys = KeyResource::collection($keys);

            return $keys;
        });
    }
}