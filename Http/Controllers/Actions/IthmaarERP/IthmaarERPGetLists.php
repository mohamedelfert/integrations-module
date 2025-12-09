<?php

namespace Modules\Integrations\Http\Controllers\Actions\IthmaarERP;

use App\Http\Helpers\CacheHelper;
use GuzzleHttp\Client;

class IthmaarERPGetLists
{
    public function execute($list_name)
    {
        // Todo - Cache it for 5 Min
        switch ($list_name) {
            case 'countries':
                // Get Items
                $list_items = (new IthmaarERPSendRequest)->execute("IthmaarService/resources/Countries/ALL", [], 'GET');
                break;
            case 'banks':
                // Get Items
                $list_items = (new IthmaarERPSendRequest)->execute("IthmaarService/resources/Banks/ALL", [], 'GET');
                break;
            default:
                return null;
                break;
        }

        if(isset($list_items['payLoad'])){
            $list_items_payload = $list_items['payLoad'];
            return array_map(
                function ($item) {
                    return ['value' => $item['key'], 'label' => $item['localName']];
                }, $list_items_payload);
        }

        return $list_items;
    }
}