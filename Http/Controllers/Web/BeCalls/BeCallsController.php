<?php

namespace Modules\Integrations\Http\Controllers\Web\BeCalls;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers\ServiceResponse;
use Carbon\Carbon;
use Auth;
use Modules\Integrations\Http\Requests\BeCalls\SearchBeCallsRequest;
use Modules\Integrations\Http\Controllers\Actions\BeCalls\SearchBeCallsAction;

class BeCallsController extends Controller
{

    public function search(SearchBeCallsRequest $request, SearchBeCallsAction $action)
    {
        // Search
        $results = $action->execute($request);

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Search is Successfully Done.';
        $resp->status = true;
        $resp->data = $results;
        return response()->json($resp, 200);
    }
}
