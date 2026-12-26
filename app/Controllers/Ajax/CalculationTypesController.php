<?php

namespace app\Controllers\Ajax;

use app\Support\Services;
use DI\Attribute\Inject;

class CalculationTypesController
{

    #[Inject]
    private Services $services;

    public function getTypes(): never
    {
        echo json_encode($this->services->calculationType);
        exit();
    }
}
