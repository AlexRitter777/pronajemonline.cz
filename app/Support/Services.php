<?php

namespace app\Support;

use app\Enums\SettlementType;

class Services
{
    private array $services;

    public function __construct()
    {
        $this->services = config('pronajemonline');
    }

    public $rentFinishReasons = array(
        'Výpověď',
        'Ukončení smlouvy na dobu určitou',
        'Jiný'
    );

    public $depositItems = array(
        'Přeplatek z vyúčtování služeb',
        'Nedoplatek z vyúčtování služeb',
        'Přeplatek z vyúčtování spotřeby elektřiny',
        'Nedoplatek z vyúčtování spotřeby elektřiny',
        'Přeplatek z vyúčtování spotřeby plynu',
        'Nedoplatek z vyúčtování spotřeby plynu',
        'Přeplatek z vyúčtování spotřeby vody',
        'Nedoplatek z vyúčtování spotřeby vody',
        'Přeplatek z vyúčtování stočného',
        'Nedoplatek z vyúčtování stočného',
        'Přeplatek nájemného',
        'Nedoplatek nájemného',
        'Jiný přeplatek',
        'Jiný nedoplatek',
        'Vada/poškození'
    );

    public $calculationType = array(
        'Vyúčtování spotřeby plynu',
        'Vyúčtování spotřeby vody',
        'Vyúčtování stočného'
    );

    private function getServicesAndUtilities() {
        return array_merge(
            $this->services['services'],
            $this->services['utilities']
        );
    }

    /**
     * Expenses offered for the given settlement type. The simplified settlement has no meters,
     * so water and heating are entered there as ordinary expenses.
     */
    public function getServicesForType(?string $type) : array
    {
        return SettlementType::tryFrom($type ?? '') === SettlementType::EASY_SERVICES
            ? $this->getServicesAndUtilities()
            : $this->getServices();
    }

    private function getServices() {
        return $this->services['services'];
    }

    public function getSimplyList($data){
        $count = count($data);
        $i = 0;
        echo '<option id="empty-option"></option>';
        while ($i < $count)
        {
            echo('<option value ="' . $data[$i] . '">'. $data[$i] .'</option>');
            $i++;
        }
    }
}