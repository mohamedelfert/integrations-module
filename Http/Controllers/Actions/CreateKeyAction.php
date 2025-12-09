<?php

namespace Modules\Integrations\Http\Controllers\Actions;

use Modules\Integrations\Key;
use Modules\Integrations\Http\Resources\KeyResource;

class CreateKeyAction
{
    public function __construct()
    {
        //
    }

    public function execute(array $data) : KeyResource
    {
        // Create the key
        $key = new Key($data);
        $key->save();

        // Transform the result
        $key = new KeyResource($key);

        // Return the response
        return $key;
    }
}