<?php

namespace app\Controllers\Ajax;

class MeterTypesController
{

    public function getMeterTypes()
    {
        $data = config('vyuctovano.meter_types');

        echo json_encode($data);
    }
}