<?php

namespace Modules\Integrations\Http\Controllers\Actions;

use Modules\Integrations\Key;

class DeleteKeyAction
{
    public function __construct()
    {
        //
    }

    public function execute($id)
    {
        // Get the key
        $key = Key::find($id);

        // Delete the key
        $key->delete();

        // Return the response
        return null;
    }
}