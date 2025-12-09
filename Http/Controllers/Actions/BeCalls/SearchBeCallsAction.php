<?php

namespace Modules\Integrations\Http\Controllers\Actions\BeCalls;

use Cache;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Modules\Leads\Lead;

class SearchBeCallsAction
{
    public function __construct()
    {
        //
    }

    public function execute(Request $request)
    {
        // Get Phone Numbers
        $lead = Lead::where('id', $request->input('id'))->first();
        if(!$lead){return null;}
        
        $phones = $lead->phones ? $lead->phones->pluck('format_national')->toArray() : null;
        if(!$phones){return null;}
        $phones = implode(',', $phones);

        // Get Token
        $token = (new GetTokenBeCallsAction)->execute();

        $client = new Client(['headers' => [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => 'Bearer '.$token,
        ]]);

        try{
            return json_decode($client->request('POST', env('BECALLS_URL').'/calls-logs/search', [
            	'form_params' => [
                    'domain' => request()->getHttpHost(),
                    'mobile_numbers' => str_replace(' ', '', $phones),
                ]
            ])->getBody()->getContents(), true);
            
        }catch (RequestException $e){
            if ($e->getResponse() && $e->getResponse()->getStatusCode() == '400') {
	        	//
            }
        }
        return null;        
    }
}