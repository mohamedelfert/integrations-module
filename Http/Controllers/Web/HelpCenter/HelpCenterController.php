<?php

namespace Modules\Integrations\Http\Controllers\Web\HelpCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers\ServiceResponse;
use Carbon\Carbon;
use Auth;
use Modules\Integrations\Http\Requests\HelpCenter\SearchHelpCenterRequest;
use Modules\Integrations\Http\Controllers\Actions\HelpCenter\SearchHelpCenterAction;
use Modules\Integrations\Http\Controllers\Actions\HelpCenter\GetHelpCenterPostContentAction;

class HelpCenterController extends Controller
{

    public function index(Request $request)
    {
        $blade_name = ($request->ajax() ? 'index-partial' : 'index'); // Handle Partial Return
        return view('integrations::help_center.'.$blade_name);
    }

    public function search(SearchHelpCenterRequest $request, SearchHelpCenterAction $action)
    {
        // Search
        $inputs = $request->all();
        $results = $action->execute($request, $inputs['term']);

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Search is Successfully Done.';
        $resp->status = true;
        $resp->data = $results ? $results['data'] : null;
        return response()->json($resp, 200);
    }

    public function getPostContent(Request $request, $id, GetHelpCenterPostContentAction $action)
    {
        // Get Post Content
        $post_content = $action->execute($request, $id);

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = null;
        $resp->status = true;
        $resp->data = $post_content ? $post_content['data'] : null;
        return response()->json($resp, 200);
    }
}
