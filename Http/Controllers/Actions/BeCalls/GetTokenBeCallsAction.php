<?php

namespace Modules\Integrations\Http\Controllers\Actions\BeCalls;

use Cache;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class GetTokenBeCallsAction
{
    public function __construct()
    {
        //
    }

    public function execute()
    {
        // return Cache::rememberForever('be_calls_token', function() {
            // Login
            $response = (new Client)->request('POST', env('BECALLS_URL').'/auth/login', [
                'form_params' => [
                    'domain' => request()->getHttpHost(),
                    'email' => env('BECALLS_EMAIL'),
                    'password' => env('BECALLS_PASSWORD'),
                ],
            ]);
    
            return $response ? json_decode((string) $response->getBody(), true)['token'] : null;
        // });
    }
}