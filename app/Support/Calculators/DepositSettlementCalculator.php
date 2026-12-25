<?php

declare(strict_types=1);

namespace app\Support\Calculators;

use app\DTO\Contracts\SettlementData;
use app\DTO\Contracts\SettlementResult;
use app\DTO\DepositSettlementData;
use app\DTO\DepositSettlementResult;

final class DepositSettlementCalculator extends Calculator
{
    public function calculate(SettlementData $d): SettlementResult
    {
        $d instanceof DepositSettlementData
            || throw new \InvalidArgumentException(
                self::class . ' expects DepositSettlementData, got ' . $d::class
            );

        $items = $this->itemsTotals($d->depositItems, $d->depositItemsPrice);

        $final = $this->finalCalculation($d->deposit + $items['additions'], $items['deductions']);

        return new DepositSettlementResult(
            input:       $d,
            itemAmounts: $items['amounts'],
            additions:   $items['additions'],
            deductions:  $items['deductions'],
            balance:     $final['value'],
            balanceText: $final['text'],
        );
    }
}
