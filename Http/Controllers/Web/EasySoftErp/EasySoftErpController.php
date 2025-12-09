<?php

namespace Modules\Integrations\Http\Controllers\Web\EasySoftErp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers\ServiceResponse;
use Carbon\Carbon;
use Auth;
use Modules\Integrations\Http\Controllers\Actions\EasySoftERP\GetUnitInstallmentsFromEasySoftERPAction;

class EasySoftErpController extends Controller
{
    /**
     * Get Unit Installments
     *
     * @return [json] ServiceResponse object
     */
    public function getUnitInstallments(Request $request, $code)
    {
        if($request->ajax()):
            // Get installments
            $installments = (new GetUnitInstallmentsFromEasySoftERPAction)->execute($code);

            // Return
            return view('integrations::easy-soft.modals.unit-installments', compact('installments'), []);
        endif;
    }
}
