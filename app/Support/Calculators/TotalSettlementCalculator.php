<?php

declare(strict_types=1);

namespace app\Support\Calculators;

use app\DTO\Contracts\SettlementData;
use app\DTO\Contracts\SettlementResult;
use app\DTO\TotalSettlementData;
use app\DTO\TotalSettlementResult;

final class TotalSettlementCalculator extends Calculator
{
    public function calculate(SettlementData $d): SettlementResult
    {
        $d instanceof TotalSettlementData
            || throw new \InvalidArgumentException(
                self::class . ' expects TotalSettlementData, got ' . $d::class
            );

        $items = $this->itemsTotals($d->depositItems, $d->depositItemsPrice);

        $final = $this->finalCalculation($items['additions'], $items['deductions']);

        return new TotalSettlementResult(
            input:       $d,
            itemAmounts: $items['amounts'],
            additions:   $items['additions'],
            deductions:  $items['deductions'],
            balance:     $final['value'],
            balanceText: $final['text'],
        );
    }
}
