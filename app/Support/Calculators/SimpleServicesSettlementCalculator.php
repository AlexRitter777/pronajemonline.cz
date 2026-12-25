<?php

declare(strict_types=1);

namespace app\Support\Calculators;

use app\DTO\Contracts\SettlementData;
use app\DTO\Contracts\SettlementResult;
use app\DTO\SimpleServicesSettlementData;
use app\DTO\SimpleServicesSettlementResult;

final class SimpleServicesSettlementCalculator extends Calculator
{
    /** The simplified settlement always covers a whole calendar year. */
    private const MONTHS = 12;

    public function calculate(SettlementData $d): SettlementResult
    {
        $d instanceof SimpleServicesSettlementData
            || throw new \InvalidArgumentException(
                self::class . ' expects SimpleServicesSettlementData, got ' . $d::class
            );

        $servicesCostTotal = $this->costsPerPeriod(self::MONTHS, $d->servicesCost);
        $final = $this->finalCalculation($d->advancedPayments, $servicesCostTotal['commonCosts']);

        return new SimpleServicesSettlementResult(
            input:             $d,
            servicesCostTotal: $servicesCostTotal,
            oneCostPerPeriod:  $this->costsPerPeriodArray(self::MONTHS, $d->servicesCost),
            balance:           $final['value'],
            balanceText:       $final['text'],
        );
    }
}
