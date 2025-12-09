<?php

namespace Modules\Integrations\Http\Controllers\Web\IthmaarErp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers\ServiceResponse;
use Carbon\Carbon;
use Auth;
use Modules\Integrations\Http\Controllers\Actions\IthmaarERP\IthmaarERPSendRequest;
use Modules\Leads\Lead;
use Modules\Opportunities\Http\Controllers\Actions\V2\Opportunities\CreateOpportunityAction;
use Modules\Integrations\Http\Controllers\Actions\IthmaarERP\IthmaarERPGetLists;
use Modules\Opportunities\Http\Resources\OpportunityResource;

class IthmaarErpController extends Controller
{
    // scp -P 40777 ./Modules/Integrations/Http/Controllers/Web/IthmaarErp/IthmaarErpController.php root@82.201.143.134:/var/www/html/amf.8xcrm.com/Modules/Integrations/Http/Controllers/Web/IthmaarErp/
    /**
     * Get Unit Installments
     *
     * @return [json] ServiceResponse object
     */
    public function createOffer(Request $request, $lead_id)
    {
        if($request->ajax()):
            // Get Lead
            $lead = Lead::find($lead_id);

            // Check ERP internal_code
            if(is_null($lead->migration_id)){
                $nationalities_list = (new IthmaarERPGetLists)->execute('countries');
                
                // Return
                return view('integrations::ithmar-erp.create-customer', compact('lead'), ['nationalities_list' => $nationalities_list]);
            }else{
                // Return
                return view('integrations::ithmar-erp.create-offer-master', compact('lead'), [
                    'lead_id' => $lead->id,
                    'bpKey' => $lead->migration_id,
                    'boxed_view' => true
                ]);
            }
        endif;
    }

    public function storeCustomer(Request $request)
    {
        // Data Setup
        $data = $request->all();

        // Create Customer inside Ithmaar
        $ithmaar_customer = (new IthmaarERPSendRequest)->execute("IthmaarService/resources/Odoo-BusinessParty", [
            "LocalName" => $data['LocalName'],
            "CouKey" => $data['CouKey'],
            "IdentityType" => $data['IdentityType'],
            "IdentityNumber" => $data['IdentityNumber'],
            "CrmKey" => (string)$data['CrmKey'], 
            "CustomerActive" => $data['CustomerActive'],
            "BpType" => $data['BpType'],
        ]);

        if(isset($ithmaar_customer['errorMessage'])){
            $resp = new ServiceResponse;
            $resp->message = $ithmaar_customer['errorMessage'];
            $resp->status = false;
            $resp->data = $ithmaar_customer;
            return response()->json($resp, 200);
        }

        $internal_code = isset($ithmaar_customer['payLoad']['businessParty']['trxCode']) ? $ithmaar_customer['payLoad']['businessParty']['trxCode'] : null;
        $bpKey = isset($ithmaar_customer['payLoad']['businessParty']['trxKey']) ? $ithmaar_customer['payLoad']['businessParty']['trxKey'] : null;

        if($bpKey){
            Lead::find($data['CrmKey'])->update([
                'internal_code' => $internal_code,
                'migration_id' => $bpKey
            ]);
        }

        $component = view('integrations::ithmar-erp.create-offer-master', [
            'lead_id' => $data['CrmKey'],
            'bpKey' => $bpKey,
        ])->render();

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Customer created successfully';
        $resp->status = true;
        $resp->data = $component;
        return response()->json($resp, 200);
    }
    
    public function createOfferMaster(Request $request)
    {
        // Data Setup
        $data = $request->all();

        // Send Request to Ithmaar
        $offer = (new IthmaarERPSendRequest)->execute("IthmaarService/resources/create-offer-master", $data);

        if(isset($offer['errorMessage'])){
            $errorMessage = explode(': ', $offer['errorMessage']);
            $offer['errorMessage'] = is_array($errorMessage) && count($errorMessage) > 1 ? $errorMessage[1] : $errorMessage[0];

            $resp = new ServiceResponse;
            $resp->message = $offer['errorMessage'];
            $resp->status = false;
            $resp->data = $offer;
            return response()->json($resp, 200);
        }

        if(isset($offer['payLoad']['offer'])){
            $offer['payLoad']['offer'] = json_decode($offer['payLoad']['offer'], true);
        }

        $lead = Lead::find($data['lead_id']);

        $component = view('integrations::ithmar-erp.offer-results', [
                        'offer' => json_decode(json_encode($offer)),
                        'lead' => $lead
                    ])->render();

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = 'Check Results.';
        $resp->status = true;
        $resp->data = $component;
        return response()->json($resp, 200);
    }

    public function storeOffer(Request $request)
    {
        // Data Setup
        $data = $request->all();

        // Store Request inside Ithmaar
        $offer = (new IthmaarERPSendRequest)->execute("IthmaarService/resources/create-offer-request", [
            "fomKey" => $data['fomKey'],
            "fpCode" => $data['fpCode']
        ]);

        if(isset($offer['errorMessage'])){
            $offer['errorMessage'] = str_replace("UnExpected Error Call System Support !", "UnExpected Error Call Ithmaar System Support!", $offer['errorMessage']);
            $resp = new ServiceResponse;
            $resp->message = $offer['errorMessage'];
            $resp->status = false;
            $resp->data = $offer;
            return response()->json($resp, 200);
        }else{
            // Request Created, Create New Deal
            $opportunitable_id = $data['lead_id'];
            $opportunitable_type = Lead::class;
            $lead = Lead::find($opportunitable_id);
            $data['amount'] = str_replace(',', '', $data['amount']);
            $amount = (int) number_format($data['amount'], 0, '', '');
            $opportunity_data = [
                'pipeline_id' => 1,
                'pipeline_stage_id' => 1,
                'currency_code' =>'egp',
                'name' => $lead->full_name,
                'amount' => $amount
            ];

            $opportunity = (new CreateOpportunityAction)->execute($opportunity_data, $opportunitable_id, $opportunitable_type, $lead->interests_ids, $lead->tags_ids, null, $lead->assignees_ids);

            if(isset($offer['payLoad'])){
                \Modules\Opportunities\Opportunity::find($opportunity->id)->update([
                    'migration_id' => (int)$offer['payLoad']
                ]);
            }

            $opportunity = new OpportunityResource($opportunity);

            // Return the response
            $resp = new ServiceResponse;
            $resp->message = 'Request created successfully';
            $resp->status = true;
            $resp->data = view('opportunities::components.opportunity', ['opportunity' => json_decode(json_encode($opportunity)), 'id' => $opportunity->opportunitable_id, 'type' => 'leads'])->render();
            return response()->json($resp, 200);
        }
    }
}
