<?php

namespace Modules\Integrations\Http\Controllers\Actions\HelpCenter;

use Cache;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class GetHelpCenterPostContentAction
{
    public function __construct()
    {
        //
    }

    public function execute(Request $request, $id)
    {
        $request_parameters = [];

        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => env('HELP_CENTER_SECRET_KEY'),
        ];
        $client = new Client(['headers' => $headers]);
        $response_code = null;
        
        try {
            $resp = $client->request('GET', env('HELP_CENTER_URL').'/posts/get-post-content-by-id/'.$id, [
                'form_params' => $request_parameters
            ]);
            $response_code = $resp->getStatusCode();
            
            return json_decode($resp->getBody()->getContents(), true);
        } catch (RequestException $e) { 
            $response_code = $e->getResponse()->getStatusCode();
            if ($e->getResponse()->getStatusCode() == '400') {
                return json_decode($e->getResponse()->getBody(true), true);
            }
            return null;
        }
    }
}