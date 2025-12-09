<?php

namespace Modules\Integrations\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers\ServiceResponse;
use Carbon\Carbon;
use Auth;
use Modules\Integrations\Http\Requests\CreateKeyRequest;
use Modules\Integrations\Http\Requests\UpdateKeyRequest;
use Modules\Integrations\Http\Requests\GetKeysRequest;
use Modules\Integrations\Http\Requests\DeleteKeyRequest;
use Modules\Integrations\Http\Controllers\Actions\CreateKeyAction;
use Modules\Integrations\Http\Controllers\Actions\UpdateKeyAction;
use Modules\Integrations\Http\Controllers\Actions\GetKeysAction;
use Modules\Integrations\Http\Controllers\Actions\DeleteKeyAction;

class KeysController extends Controller
{
    /**
     * Create key
     *
     * @param  [string] key
     * @param  [string] value
     * @return [json] ServiceResponse object
     */
    public function store(CreateKeyRequest $request, CreateKeyAction $action)
    {
        // Create the key
        $key = $action->execute($request->all());

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Key created successfully';
        $resp->status = true;
        $resp->data = $key;
        return response()->json($resp, 200);
    }

    /**
     * Update key
     *
     * @param  [integer] id
     * @param  [string] key
     * @param  [string] value
     * @return [json] ServiceResponse object
     */
    public function update(UpdateKeyRequest $request, UpdateKeyAction $action)
    {
        // Update the key
        $key = $action->execute($request->input('id'), $request->except(['id']));

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Key updated successfully';
        $resp->status = true;
        $resp->data = $key;
        return response()->json($resp, 200);
    }

    /**
     * Get keys
     *
     * @return [json] ServiceResponse object
     */
    public function getKeys(GetKeysRequest $request, GetKeysAction $action)
    {
        // Get keys
        $keys = $action->execute();

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Keys retrieved successfully';
        $resp->status = true;
        $resp->data = $keys;
        return response()->json($resp, 200);
    }

    /**
     * Delete key
     *
     * @param  [integer] id
     * @return [json] ServiceResponse object
     */
    public function delete(DeleteKeyRequest $request, DeleteKeyAction $action)
    {
        // Delete the key
        $action->execute($request->input('id'));

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Key deleted successfully';
        $resp->status = true;
        $resp->data = null;
        return response()->json($resp, 200);
    }
}
