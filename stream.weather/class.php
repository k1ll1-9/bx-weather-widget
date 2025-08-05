<?php

declare(strict_types=1);

use Bitrix\Main\Web\HttpClient;

class  CStreamWeather extends CBitrixComponent
{
    private array $conditions = [
        'clear' => 'ясно',
        'partly-cloudy' => 'малооблачно',
        'cloudy' => 'облачно с прояснениями',
        'overcast' => 'пасмурно',
        'light-rain' => 'небольшой дождь',
        'rain' => 'дождь',
        'heavy-rain' => 'сильный дождь',
        'showers' => 'ливень',
        'wet-snow' => 'дождь со снегом',
        'light-snow' => 'небольшой снег',
        'snow' => 'снег',
        'snow-showers' => 'снегопад',
        'hail' => 'град',
        'thunderstorm' => 'гроза',
        'thunderstorm-with-rain' => 'дождь с грозой',
        'thunderstorm-with-hail' => 'гроза с градом',
    ];

    private function getYandexWeatherData(): void
    {
        $http = new HttpClient();
        $http->setHeader('X-Yandex-Weather-Key', $this->arParams['API_KEY']);
        $uri = new \Bitrix\Main\Web\Uri('https://api.weather.yandex.ru/v2/forecast');
        $uri->addParams([
            'lat' => 55.755864,
            'lon' => 37.617698,
            'lang' => 'ru_RU',
            'limit' => 1
        ]);

        $data = json_decode($http->get($uri), true);

        $this->arResult['CONDITION'] = $this->conditions[$data['fact']['condition']];
        $this->arResult['TEMPERATURE'] = $data['fact']['temp'];
        $this->arResult['ICON'] = 'https://yastatic.net/weather/i/icons/funky/dark/'.$data['fact']['icon'].'.svg';
    }

    public function executeComponent(): void
    {
        $this->getYandexWeatherData();
        $this->arResult['SORT'] = $this->arParams['SORT'];
        $this->IncludeComponentTemplate();
    }
}
