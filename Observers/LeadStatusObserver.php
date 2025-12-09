<?php

namespace Modules\Integrations\Observers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Modules\Integrations\IntegrationRequest;

class LeadStatusObserver
{
    private $config = null;

    public function updated($lead)
    {
        // Only run when status actually changes
        if (!$lead->wasChanged('status')) {
            return;
        }

        // Find LeadsMart ID (from column or description)
        $leadsMartId = $this->getLeadsMartId($lead);
        if (!$leadsMartId) {
            return;
        }

        // Send status update
        $this->sendStatusToLeadsMart($leadsMartId, $lead->status);
    }

    private function getLeadsMartId($lead)
    {
        // Option 1: You have a column leads_mart_id
        if (!empty($lead->leads_mart_id)) {
            return $lead->leads_mart_id;
        }

        // Option 2: Parse from description (fallback)
        if ($lead->description && preg_match('/LeadsMart_id[\s:]*(\d+)/i', $lead->description, $m)) {
            return $m[1];
        }

        return null;
    }

    private function getConfig()
    {
        if ($this->config !== null) {
            return $this->config;
        }

        $this->config = DB::table('integration_requests')
            ->where('is_config', 1)
            ->where('url', 'leadsmart_config')
            ->first();

        return $this->config;
    }

    private function sendStatusToLeadsMart($leadId, $status)
    {
        $configRow = $this->getConfig();

        if (!$configRow) {
            return; // No config found
        }

        $config = json_decode($configRow->request_parameters, true);

        // Check if enabled and has required data
        if (empty($config['enabled']) || empty($config['feedback_url']) || empty($config['secret_key'])) {
            return;
        }

        $payload = [
            'lead_id'     => $leadId,
            'lead_status' => $status,
        ];

        try {
            $response = Http::withHeaders([
                'X-Secret-Key' => $config['secret_key']
            ])->asForm()->post($config['feedback_url'], $payload);

            $code = $response->status();
            $body = $response->json() ?: $response->body();
        } catch (\Exception $e) {
            $code = 500;
            $body = ['error' => $e->getMessage()];
        }

        // Log the real request (normal row, is_config = 0 by default)
        IntegrationRequest::create([
            'url'                => $config['feedback_url'],
            'request_method'     => 'POST',
            'request_parameters' => $payload,
            'response_code'      => $code,
            'response'           => is_array($body) ? $body : ['raw' => (string)$body],
        ]);
    }
}