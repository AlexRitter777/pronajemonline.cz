<?php

namespace app\Controllers\Ajax;

use app\Support\Services;
use DI\Attribute\Inject;

class MeterTypesOptionsListController
{

    #[Inject]
    private Services $services;


    public function getMeterTypesOptionsList() : never
    {
        $data = config('vyuctovano.meter_types');
        $this->services->getSimplyList($data);
        exit();
    }


}