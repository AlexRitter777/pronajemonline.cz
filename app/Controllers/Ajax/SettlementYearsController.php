<?php

namespace app\Controllers\Ajax;

use wolfy\base\Controller;

class SettlementYearsController extends Controller
{
    public function getList(): never
    {
        echo json_encode(range(date('Y'), date('Y') - 7));
        exit();
    }

}