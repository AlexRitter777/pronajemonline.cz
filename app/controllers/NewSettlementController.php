<?php

namespace app\controllers;

use pronajem\base\Controller;

class NewSettlementController extends Controller
{

    public function index()
    {

        $this->setMeta('Nové vyúčtováíní', 'Vyberte jeden z dostupných typů vyúčtování.');

    }
}