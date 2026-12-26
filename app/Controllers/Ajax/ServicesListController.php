<?php

namespace app\Controllers\Ajax;

use app\Support\Services;
use DI\Attribute\Inject;
use pronajem\base\Controller;

class ServicesListController extends Controller
{

    #[Inject]
    private Services $services;

    public function getServicesList() : never
    {

        $list = $this->services->getServicesForType($_GET['type'] ?? null);

        echo json_encode($list);
        exit();

    }

}