<?php

namespace Modules\Integrations\Http\Controllers\Actions\OpenWeatherMap;

use Cache, App, Auth;
use GuzzleHttp\Client;
use Carbon\Carbon;

class GetCurrentWeatherDataAction
{
    public function execute($lat, $lon)
    {
        return Cache::remember(Auth::user()->id.'_current_weather_data_'.App::getLocale(), 10800, function () use($lat, $lon) { // remember for 3 hours
            try {
                $lang = App::getLocale() ? App::getLocale() : 'en';
                $client = new Client();
                $api_url = "https://api.openweathermap.org/data/2.5/weather?lat={$lat}&lon={$lon}&lang={$lang}&units=metric&appid=".env('OPEN_WEATHER_MAP_KEY');
                $resp = $client->request('GET', $api_url, []);
                $content = json_decode($resp->getBody()->getContents(), true);
                // Get Icon
                if($content){
                    $content['icon'] = (new GetWeatherIconAction)->execute($content['weather'][0]['icon']);
                    $content['sunrise'] = isset($content['sys']) ? Carbon::createFromTimestamp($content['sys']['sunrise'])->format('h:i A') : null;
                    $content['sunset'] = isset($content['sys']) ? Carbon::createFromTimestamp($content['sys']['sunset'])->format('h:i A') : null;
                    return $content;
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