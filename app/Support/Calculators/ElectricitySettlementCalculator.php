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

        $rentMonths = $this->twoDatesMonthDiff($d->rentStartDate, $d->rentFinishDate);
        $consumption = $this->diffValue($d->initialValueOne, $d->endValueOne);

        $monthlyTotal = $this->totalValue($rentMonths, $d->electroPriceMonth);
        $consumptionTotal = $this->totalValue($consumption, $d->electroPriceKWh);

        $allCostsTotal = $this->costsPerPeriod($rentMonths, [
            $monthlyTotal,
            $consumptionTotal,
            $d->electroPriceAdd,
        ]);

        $final = $this->finalCalculation($d->advancedPayments, $allCostsTotal['commonCosts']);

        return new ElectricitySettlementResult(
            input:            $d,
            rentMonths:       $rentMonths,
            consumption:      $consumption,
            monthlyTotal:     $monthlyTotal,
            consumptionTotal: $consumptionTotal,
            allCostsTotal:    $allCostsTotal,
            balance:          $final['value'],
            balanceText:      $final['text'],
        );
    }
}
