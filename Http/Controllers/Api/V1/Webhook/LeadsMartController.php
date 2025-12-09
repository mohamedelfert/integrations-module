<?php

namespace Modules\Integrations\Http\Controllers\Api\V1\Webhook;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
use Modules\Integrations\IntegrationRequest;

class LeadsMartController extends Controller
{
    public function storeLead(Request $request)
    {
        $data = $request->all();

        // Log incoming request
        IntegrationRequest::create([
            'url'                => url()->current(),
            'request_method'     => 'POST',
            'request_parameters' => $data,
            'response_code'      => 200,
            'response'           => ['status' => 'lead_received_from_leadsmart'],
        ]);

        $leadsMartId = $data['id'] ?? null;
        if (!$leadsMartId) {
            return response()->json(['error' => 'Missing lead ID'], 400);
        }

        // Get OAuth token (cached ~1 hour)
        $tokenData = cache()->remember('8xcrm_oauth_token_leadsmart', 3500, function () {
            $response = Http::asForm()->post('https://testing.8xcrm.com/oauth/token', [
                'grant_type'    => 'password',
                'client_id'     => '4',
                'client_secret' => 'XckDNqTE6dAJlwQ3W8e4iBVwpMf9gEynnjyVw2kI',
                'username'      => 'support@8worx.com',
                'password'      => '123456',
            ]);
            return $response->json();
        });

        if (empty($tokenData['access_token'])) {
            return response()->json(['error' => 'Authentication failed'], 500);
        }

        // Build payload for 8X CRM storeLead API
        $name = explode(' ', $data['name'] ?? 'Unknown Unknown', 2);
        $payload = [
            'title'           => '',
            'first_name'      => $name[0] ?? '',
            'middle_name'     => '',
            'last_name'       => $name[1] ?? '',
            'full_name'       => $data['name'] ?? 'Unknown',
            'description'     => "Lead From LeadsMart\nLeadsMart_id: {$leadsMartId}\nCountry: {$data['country']}",
            'company'         => $data['company_name'] ?? '',
            'address'         => $data['country'] ?? '',
            'phones'          => [['phone' => $data['phone'] ?? '', 'country_code' => 'EG']],
            'social_accounts' => [['social_account' => $data['email'] ?? '', 'account_type_id' => 22]],
            'form_id'         => 'LeadsMart',
        ];

        // Call real 8X CRM API
        $response = Http::withHeaders([
            'Authorization' => $tokenData['token_type'] . ' ' . $tokenData['access_token'],
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
        ])->post('https://testing.8xcrm.com/api/v1/lead_generation/web_form_routings/storeLead', $payload);

        // Log the CRM API call
        IntegrationRequest::create([
            'url'                => 'https://testing.8xcrm.com/api/v1/lead_generation/web_form_routings/storeLead',
            'request_method'     => 'POST',
            'request_parameters' => $payload,
            'response_code'      => $response->status(),
            'response'           => $response->json() ?: $response->body(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lead created successfully',
            'crm_response' => $response->json()
        ]);
    }
}
