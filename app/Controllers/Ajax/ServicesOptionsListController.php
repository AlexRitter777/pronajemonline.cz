<?php

namespace app\Controllers\Ajax;

use app\Support\Services;
use DI\Attribute\Inject;

class ServicesOptionsListController
{

    #[Inject]
    private Services $services;

    public function getServicesOptionsList() : never
    {

        $list = $this->services->getServicesForType($_GET['type'] ?? null);

        $this->services->getSimplyList($list);
        exit();

    }

}