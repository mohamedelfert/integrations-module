<?php

namespace Modules\Integrations\Http\Controllers\Api\V1\IthmaarERP;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers\ServiceResponse;
use Carbon\Carbon;
use Auth;
use Modules\Integrations\Http\Requests\IthmaarERP\IthmaarERPAMFDoActionRequest;
use Modules\Integrations\Http\Controllers\Actions\IthmaarERP\IthmaarERPAMFDoAction;

class IthmaarERPController extends Controller
{

    public function doActionAmf(IthmaarERPAMFDoActionRequest $request, IthmaarERPAMFDoAction $action)
    {
        // Search
        $actions = $action->execute($request);

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Actions have been successfully created.';
        $resp->status = true;
        $resp->data = $actions;
        return response()->json($resp, 200);
    }
}
