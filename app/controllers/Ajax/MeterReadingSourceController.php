<?php

namespace app\controllers\Ajax;

use app\Enums\SettlementType;

class MeterReadingSourceController
{

    public function getMeterTypes()
    {
        // Readings come from the supplier's invoice there, not from the building manager's settlement
        $key = match (SettlementType::tryFrom($_GET['type'] ?? '')) {
            SettlementType::ELECTRO, SettlementType::UNIVERSAL => 'electro_meter_reading_source',
            default => 'meter_reading_source',
        };

        echo json_encode(config("pronajemonline.{$key}"));
    }
}
