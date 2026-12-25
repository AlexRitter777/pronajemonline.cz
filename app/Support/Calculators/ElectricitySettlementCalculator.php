<?php

declare(strict_types=1);

namespace app\Support\Calculators;

use app\DTO\Contracts\SettlementData;
use app\DTO\Contracts\SettlementResult;
use app\DTO\ElectricitySettlementData;
use app\DTO\ElectricitySettlementResult;

final class ElectricitySettlementCalculator extends Calculator
{
    public function calculate(SettlementData $d): SettlementResult
    {
        $d instanceof ElectricitySettlementData
            || throw new \InvalidArgumentException(
                self::class . ' expects ElectricitySettlementData, got ' . $d::class
            );

        return new ElectricitySettlementResult(
            ...$this->singleMeterCosts(
                $d->rentStartDate,
                $d->rentFinishDate,
                $d->initialValueOne,
                $d->endValueOne,
                $d->electroPriceMonth,
                $d->electroPriceKWh,
                $d->electroPriceAdd,
                $d->advancedPayments,
            ),
            input: $d,
        );
    }
}
