<?php

namespace Modules\Integrations\Http\Controllers\Actions;

use Modules\Integrations\Key;
use Modules\Integrations\Http\Resources\KeyResource;

class UpdateKeyAction
{
    public function __construct()
    {
        //
    }

    public function execute($id, array $data) : KeyResource
    {
        // Get the key
        $key = Key::find($id);

        // Update the key
        $key->update($data);

        // Transform the result
        $key = new KeyResource($key);

        // Return the response
        return $key;
    }
}