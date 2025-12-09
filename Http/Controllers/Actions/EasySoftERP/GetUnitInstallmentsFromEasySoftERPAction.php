<?php

namespace Modules\Integrations\Http\Controllers\Actions\EasySoftERP;

use Modules\Settings\Http\Controllers\Actions\GetSettingsAction;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Modules\Integrations\IntegrationRequest;
use Carbon\Carbon, stdClass;

class GetUnitInstallmentsFromEasySoftERPAction
{
    public function execute($unit_code)
    {
        // Get Token
        $easy_soft_connection = (new ConnectToEasySoftERPAction)->execute();

        if($easy_soft_connection){
            $token = $easy_soft_connection['token'];
            $server_url = $easy_soft_connection['server_url'];

            // Get Unit Installments
            $request_parameters = [];
            $headers = [
                'Authorization' => "Bearer {$token}",
                'Content-Type' => 'application/json'
            ];
            $client = new Client(['headers' => $headers]);
            $response_code = null;
            try {
                $resp = $client->request('GET', $server_url."/api/FinCredits/{$unit_code}", [
                    'json' => $request_parameters
                ]);
                $response_code = $resp->getStatusCode();
                $resp = json_decode($resp->getBody()->getContents(), true);
            } catch (RequestException $e) { 
                $response_code = $e->getResponse()->getStatusCode();
                if ($e->getResponse()->getStatusCode() == '400') {
                    $resp = json_decode($e->getResponse()->getBody(true), true);
                }
                dd("Error from ERP: Code {$e->getResponse()->getStatusCode()}");
            }

            // Create integration request record
            $integration_request = IntegrationRequest::create([
                'url' => $server_url.'/api/Customers',
                'request_method' => 'POST',
                'request_parameters' => $request_parameters,
                'response_code' => $response_code,
                'response' => json_encode($resp)
            ]);

            if ($response_code == 200 && isset($resp['ResponseObject'])) {
                $installments = $resp['ResponseObject'];

                $installments_collection = new stdClass();
                $installments_collection->count = 0;
                $installments_collection->Customer_name = 0;
                $installments_collection->installments = [];

                foreach ($installments as $installment) {
                    $installments_collection->count = $installment['CreditsNo'];
                    $installments_collection->customer_name = $installment['CustName'];

                    try {
                        $due_date = Carbon::createFromFormat("Y-m-d", str_replace('T00:00:00', '', $installment['CreditDueDate']), 'Africa/Cairo')->format('j-M-Y');
                        $payment_date = Carbon::createFromFormat("Y-m-d", str_replace('T00:00:00', '', $installment['Paydate']), 'Africa/Cairo')->format('j-M-Y');
                    } catch (RequestException $e) {
                        $due_date = str_replace('T00:00:00', '', $installment['CreditDueDate']);
                        $payment_date = str_replace('T00:00:00', '', $installment['Paydate']);
                    }
                    
                    $installments_collection->installments[] = [
                        'installment_no' => $installment['CreditNo'],
                        'due_amount' => number_format($installment['CreditValue'], 2),
                        'due_date' => $due_date,
                        'paid_amount' => number_format($installment['CreditPrvValue'], 2),
                        'is_paid' => $installment['Payed'],
                        'payment_date' => $payment_date,
                    ];
                }
                return $installments_collection;
            }
        }

        return null;
    }
}