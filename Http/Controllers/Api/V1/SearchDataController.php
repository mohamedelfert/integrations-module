<?php

namespace Modules\Integrations\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers\ServiceResponse;
use Modules\Leads\Lead;

class SearchDataController extends Controller
{
    public function searchContactByPhoneNumber(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|max:15',
        ]);
        
        // Get the phone number from the request
        $phone_number = $request->input('phone_number');
        
        // Find the lead by phone number
        $lead = (new Lead)->newQuery()->unduplicated()->whereHas('phones', function ($q) use ($phone_number) {
            $q->where('phone', 'like', '%'.(int)$phone_number.'%');
        })->orWhereHas('phones', function($q) use ($phone_number) {
            $q->where('format_E164', 'like', '%'.(int)$phone_number.'%'); // Using (int) to remove first ZERO
        })->with('assignment.assignees')->select('id', 'full_name')->first();
        
        if($lead){
            $assignees_call_center_extensions = array_unique($lead->assignment->assignees->pluck('call_center_extension')->toArray());
            $assignees_call_center_extensions = array_filter($assignees_call_center_extensions);
            $lead->assignees_call_center_extensions = $assignees_call_center_extensions;
            unset($lead->assignment);
        }

        // Return the response
        $resp = new ServiceResponse;
        $resp->message = null;
        $resp->status = $lead ? true : false;
        $resp->data = $lead;
        return response()->json($resp, 200);
    }
}
