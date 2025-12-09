<?php

namespace Modules\Integrations\Services\Google;

use Exception;
use Modules\Integrations\Models\Google\GoogleAccount;
use Modules\Calendar\Calendar;

class Google
{
    protected $client;

    function __construct()
    {
        $client = new \Google_Client();
        // // Set the application name, this is included in the User-Agent HTTP header.
        // $client->setApplicationName(evn('APP_NAME'));
        // // Set the authentication credentials we downloaded from Google.
        // $client->setAuthConfig('[private-path]/client_id.json');
        $client->setClientId(config('integrations.google.client_id'));
        $client->setClientSecret(config('integrations.google.client_secret'));
        // $client->setRedirectUri(config('integrations.google.redirect_uri'));
        $client->setRedirectUri('https://'.request()->getHttpHost()."/integrations/google/oauth");
        $client->setScopes(config('integrations.google.scopes'));
        $client->setApprovalPrompt(config('integrations.google.approval_prompt'));
        $client->setAccessType(config('integrations.google.access_type'));
        $client->setIncludeGrantedScopes(config('integrations.google.include_granted_scopes'));
        $this->client = $client;
    }

    public function __call($method, $args)
    {
        if (!method_exists($this->client, $method)) {
            throw new \Exception("Call to undefined method '{$method}'");
        }

        return call_user_func_array([$this->client, $method], $args);
    }

    public function service($service)
    {
        $classname = "Google_Service_$service";

        return new $classname($this->client);
    }

    // Authenticate the client with a given token
    public function connectUsing($token)
    {
        $this->client->setAccessToken($token);

        return $this;
    }

    public function revokeToken($token = null)
    {
        $token = $token ?? $this->client->getAccessToken();

        return $this->client->revokeToken($token);
    }

    public function connectWithSynchronizable($synchronizable)
    {
        $token = $this->getTokenFromSynchronizable($synchronizable);
        
        return $this->connectUsing($token);
    }

    protected function getTokenFromSynchronizable($synchronizable)
    {
        switch (true) {
            case $synchronizable instanceof GoogleAccount:
                return $synchronizable->token;

            case $synchronizable instanceof Calendar:
                return $synchronizable->googleAccount->token;
            
            default:
                throw new Exception("Invalid Synchronizable");
        }
    }
}
