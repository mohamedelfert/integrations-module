<?php

namespace Modules\Integrations\Http\Controllers\Actions\HelpCenter;

use Cache;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class SearchHelpCenterAction
{
    public function __construct()
    {
        //
    }

    public function execute(Request $request, $term)
    {
        $request_parameters = [
            'term' => $term,
            'domain' => request()->getHttpHost(),
            'user_id' => auth()->user()->id ? auth()->user()->id : '',
            'user_email' => auth()->user()->email ? auth()->user()->email : '',
            'user_name' => auth()->user()->full_name ? auth()->user()->full_name : '',
        ];

        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => env('HELP_CENTER_SECRET_KEY'),
        ];
        $client = new Client(['headers' => $headers]);
        $response_code = null;

        try {
            $resp = $client->request('POST', env('HELP_CENTER_URL').'/posts/search-post-content', [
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