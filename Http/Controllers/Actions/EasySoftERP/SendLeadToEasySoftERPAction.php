<?php

namespace Modules\Integrations\Http\Controllers\Actions\EasySoftERP;
use Modules\Settings\Http\Controllers\Actions\GetSettingsAction;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Modules\Integrations\IntegrationRequest;
use Modules\Leads\Lead;
use App\Http\Helpers\ServiceResponse;

class SendLeadToEasySoftERPAction
{
    public function execute(array $data)
    {
        $response = new ServiceResponse;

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
                $response_code = $e->getResponse()->getStatusCode();
                if ($e->getResponse()->getStatusCode() == '400') {
                    $resp = json_decode($e->getResponse()->getBody(true), true);
                }

                $response->message = 'EasySoft ERP Authentication Failed';
                $response->status = false;
                $response->data = null;
            }

            // Create integration request record
            $integration_request = IntegrationRequest::create([
                'url' => $server_url.'/api/connect/token',
                'request_method' => 'GET',
                'request_parameters' => $request_parameters,
                'response_code' => $response_code,
                'response' => json_encode($resp)
            ]);

            // If token returned
            if ($resp['ResponseObject'] && $resp['ResponseObject']['Token'] && !empty($resp['ResponseObject']['Token'])) {
                // Check lead exists
                $lead = Lead::with('phones')->find($data['id']);
                if ($lead) {
                    // Send lead to ERP
                    $request_parameters = [
                        'CustomerId' => $lead->id,
                        'CustomerName' => $lead->full_name,
                        'CompName' => $lead->company,
                        'Address' => $lead->address,
                        'Phone' => $lead->phones->count() ? $lead->phones->first()->phone : '',
                        'Phone2' => $lead->phones->count() > 1 ? $lead->phones()->skip(1)->first()->phone : '',
                        'Mobile' => $lead->phones->count() ? $lead->phones->first()->phone : '',
                        'Fax' => '',
                        'TaxNo' => '',
                        'taxCard' => '',
                        'CurrId' => $lead->id,
                        'Notes' => $lead->description,
                        'CustBal' => 1, //TODO: unknown parameter
                    ];
                    $headers = [
                        'Authorization' => 'Bearer '.$resp['ResponseObject']['Token'],
                        'Content-Type' => 'application/json'
                    ];
                    $client = new Client(['headers' => $headers]);
                    $response_code = null;
                    try {
                        $resp = $client->request('POST', $server_url."/api/Customers", [
                            'json' => $request_parameters
                        ]);
                        $response_code = $resp->getStatusCode();
                        $resp = json_decode($resp->getBody()->getContents(), true);
                    } catch (RequestException $e) { 
                        $response_code = $e->getResponse()->getStatusCode();
                        if ($e->getResponse()->getStatusCode() == '400') {
                            $resp = json_decode($e->getResponse()->getBody(true), true);
                        }

                        $response->message = 'EasySoft ERP Store Lead Failed';
                        $response->status = false;
                        $response->data = null;
                    }

                    // Create integration request record
                    $integration_request = IntegrationRequest::create([
                        'url' => $server_url.'/api/Customers',
                        'request_method' => 'POST',
                        'request_parameters' => $request_parameters,
                        'response_code' => $response_code,
                        'response' => json_encode($resp)
                    ]);

                    if ($response_code == 200) {
                        $response->message = 'Lead Send Successfully To EasySoft ERP';
                        $response->status = true;
                        $response->data = null;
                    }
                } else {
                    $response->message = '8X CRM Lead Not Found';
                    $response->status = false;
                    $response->data = null;
                }
            } else {
                $response->message = 'EasySoft ERP Token Not Returned';
                $response->status = false;
                $response->data = null;
            }
    	} else {
            $response->message = 'EasySoft ERP Credentials Not Found';
            $response->status = false;
            $response->data = null;
        }

        return $response;
    }
}