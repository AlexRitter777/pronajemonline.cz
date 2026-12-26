<?php

namespace app\Controllers\Ajax;

class MeterTypesController
{

    public function getMeterTypes()
    {
        $data = config('pronajemonline.meter_types');

        echo json_encode($data);
    }
}