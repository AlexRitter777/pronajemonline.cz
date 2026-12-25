<?php

namespace app\controllers\Ajax;

use app\Support\Services;
use DI\Attribute\Inject;

class DepositListsController
{

    #[Inject]
    private Services $services;

    public function getItems(): never
    {
        echo json_encode($this->services->depositItems);
        exit();
    }

    public function getRentFinishReasons(): never
    {
        echo json_encode($this->services->rentFinishReasons);
        exit();
    }
}
