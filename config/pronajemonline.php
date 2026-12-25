<?php

use app\Enums\MeterType;

return [

    'services' => [
        'Garáže',
        'Odměny výboru SVJ',
        'Odpad',
        'Společná el. energie',
        'Údržba zeleně',
        'Údržba komunikaci, pozemků, zeleně',
        'Úklid',
        'Výtah',
        'Záloha na PCO HZS Praha',
        'Zimní úklid',
        'Údržba společných prostor a revize',
        'Opravy, údržba',
        'Režie SVJ',
        'Režie - správní',
        'Provozní režie',
        'Správa domu',
        'Rozúčtování topných nákladů',
        'Náklady na odečty a rozučtování',
        'Havarijní služba',
        'Recepce',
        'Odměna správci',
    ],

    'utilities' => [
        'Spotřeba vody - studená (SUV)',
        'Spotřeba a ohřev vody - teplá (TUV)',
        'Teplo pro vytápění (UT)'
    ],

    'meter_types' => [
        MeterType::HOT_WATER->utilityName(),
        MeterType::COLD_WATER->utilityName(),
        MeterType::HEATING->utilityName(),
    ],

    'meter_reading_source' => [
        'Vyúčtování správce',
        'Předávací protokol'
    ],

    'electro_meter_reading_source' => [
        'Vyúčtování dodavatele',
        'Předávací protokol'
    ]




];
