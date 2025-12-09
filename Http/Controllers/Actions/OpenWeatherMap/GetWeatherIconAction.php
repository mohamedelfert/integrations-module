<?php

namespace Modules\Integrations\Http\Controllers\Actions\OpenWeatherMap;

use Cache;

class GetWeatherIconAction
{
    public function execute($icon_name)
    {
        return Cache::rememberForever('current_weather_icon'.$icon_name, function() use($icon_name){
            try {
                // Get Icon
                $icon_url = "http://openweathermap.org/img/wn/{$icon_name}@2x.png";
                $icon = file_get_contents($icon_url);
                if ($icon !== false){
                    return 'data:image/png;base64,'.base64_encode($icon);
                }else{
                    return null;
                }
            } catch (RequestException $e) { 
                if ($e->getResponse()->getStatusCode() == '400') {
                    return json_decode($e->getResponse()->getBody(true), true);
                }
                return null;
            }
        });
    }
}