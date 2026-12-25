<?php

namespace app\controllers\Ajax;

use app\Enums\SettlementType;

class MeterReadingSourceController
{

    public function getMeterTypes()
    {
        $key = SettlementType::tryFrom($_GET['type'] ?? '') === SettlementType::ELECTRO
            ? 'electro_meter_reading_source'
            : 'meter_reading_source';

        echo json_encode(config("pronajemonline.{$key}"));
    }
}
