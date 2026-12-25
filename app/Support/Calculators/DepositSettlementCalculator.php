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

        $itemAmounts = $this->zeroArrayConversion($d->depositItems, $d->depositItemsPrice);

        $additions = round(array_sum(array_filter($itemAmounts, static fn(float $amount): bool => $amount > 0)), 2);
        $deductions = round(abs(array_sum(array_filter($itemAmounts, static fn(float $amount): bool => $amount < 0))), 2);

        $final = $this->finalCalculation($d->deposit + $additions, $deductions);

        return new DepositSettlementResult(
            input:       $d,
            itemAmounts: $itemAmounts,
            additions:   $additions,
            deductions:  $deductions,
            balance:     $final['value'],
            balanceText: $final['text'],
        );
    }
}
