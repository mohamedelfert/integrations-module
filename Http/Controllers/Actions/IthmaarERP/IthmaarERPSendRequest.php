<?php

namespace Modules\Integrations\Http\Controllers\Actions\IthmaarERP;

use App\Http\Helpers\CacheHelper;
use GuzzleHttp\Client;
use Modules\Settings\Http\Controllers\Actions\GetSettingsAction;
use Modules\Settings\Http\Controllers\Actions\UpdateSettingAction;

class IthmaarERPSendRequest
{
    public function execute($endpoint, $data, $method = 'POST')
    {
        unset($data['_token']);

        try{
            $token = (new GetSettingsAction)->execute(array())['Integrations Module']->where('key', 'Ithmaar ERP Token')->first()->value;
            $base_url = (new GetSettingsAction)->execute(array())['Integrations Module']->where('key', 'Ithmaar ERP Server URL')->first()->value;
            $port = (new GetSettingsAction)->execute(array())['Integrations Module']->where('key', 'Ithmaar ERP Server Port')->first()->value;

            if(empty($base_url) || empty($port)){
                return null;
            }

            // If there is no token! Login to Get New One
            $token = empty($token) ? $this->login($base_url, $port) : $token;

            if(empty($token)){
                return null;
            }

            $headers = ['Authorization' => "Bearer $token"];

            $endpoint = "{$base_url}:{$port}/$endpoint";

            $request = json_decode((new Client(['headers' => $headers]))->request($method, $endpoint, ['json' => $data])->getBody()->getContents(), true);

            if(isset($request['newToken'])){
                $token = $request['newToken'];
                $headers = ['Authorization' => "Bearer $token"];
                $request = json_decode((new Client(['headers' => $headers]))->request($method, $endpoint, ['json' => $data])->getBody()->getContents(), true);
            }

            return $request;
            
        }catch (RequestException $e){
            if ($e->getResponse() && $e->getResponse()->getStatusCode() == '400') {
	        	//
            }
            dd($e->getResponse());
        }
    }

    private static function login($base_url, $port)
    {
        $username = (new GetSettingsAction)->execute(array())['Integrations Module']->where('key', 'Ithmaar ERP Username')->first()->value;
        $password = (new GetSettingsAction)->execute(array())['Integrations Module']->where('key', 'Ithmaar ERP Password')->first()->value;

        if(empty($username) || empty($password)){
            return null;
        }

        $headers = [];

        $data = [
            "userName" => $username,
            "password" => $password
        ];

        $endpoint = "{$base_url}:{$port}/IthmaarService/resources/Login";

        $request = json_decode((new Client(['headers' => $headers]))->request("POST", $endpoint, ['json' => $data])->getBody()->getContents(), true);

        if(isset($request['token'])){
            $token = $request['token'];
            $excrm_erp_token_setting_id = (new GetSettingsAction)->execute(array())['Integrations Module']->where('key', 'Ithmaar ERP Token')->first()->id;            
            (new UpdateSettingAction)->execute($excrm_erp_token_setting_id, ['value' => $token]);
            return $token;
        }

        return $request;
    }
}