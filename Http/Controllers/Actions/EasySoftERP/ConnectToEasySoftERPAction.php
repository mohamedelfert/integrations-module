<?php

namespace Modules\Integrations\Http\Controllers\Actions\EasySoftERP;

use Modules\Settings\Http\Controllers\Actions\GetSettingsAction;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Modules\Integrations\IntegrationRequest;

class ConnectToEasySoftERPAction
{
    public function execute()
    {
    	// Check  if EasySoft ERP credentials exist in settings
    	$settings = (new GetSettingsAction)->execute(array())['Integrations Module'];
    	$username = $settings->where('key', 'Easysoft ERP Username')->first()->value;
    	$password = $settings->where('key', 'Easysoft ERP Password')->first()->value;
        $branch_id = $settings->where('key', 'Easysoft ERP Branch ID')->first()->value;
    	$server_url = $settings->where('key', 'Easysoft ERP Server URL')->first()->value;


    	if ($username && !empty($username) && $password && !empty($password) && $branch_id && !empty($branch_id) && $server_url && !empty($server_url)) {
    		// Get the authorization token
            $request_parameters = [
                'UserName' => $username,
                'Password' => $password,
                'BranchId' => $branch_id,
            ]; 
            
            $headers = [
                'Content-Type' => 'application/x-www-form-urlencoded'
            ];
            $client = new Client(['headers' => $headers]);
            $response_code = null;
            try {
                $resp = $client->request('POST', $server_url."/api/connect/token", [
                    'form_params' => $request_parameters
                ]);
                $response_code = $resp->getStatusCode();
                $resp = json_decode($resp->getBody()->getContents(), true);
            } catch (RequestException $e) { 
                return null;
            }

            // Log: Create integration request record
            $integration_request = IntegrationRequest::create([
                'url' => $server_url.'/api/connect/token',
                'request_method' => 'GET',
                'request_parameters' => $request_parameters,
                'response_code' => $response_code,
                'response' => json_encode($resp)
            ]);

            // If token returned
            if ($resp['ResponseObject'] && $resp['ResponseObject']['Token'] && !empty($resp['ResponseObject']['Token'])) {
                return [
                    'token' => $resp['ResponseObject']['Token'],
                    'server_url' => $server_url
                ];
            }
    	}

        return null;
    }
}