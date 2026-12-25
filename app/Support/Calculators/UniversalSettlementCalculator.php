<?php

declare(strict_types=1);

namespace app\Support\Calculators;

use app\DTO\Contracts\SettlementData;
use app\DTO\Contracts\SettlementResult;
use app\DTO\UniversalSettlementData;
use app\DTO\UniversalSettlementResult;

final class UniversalSettlementCalculator extends Calculator
{
    public function calculate(SettlementData $d): SettlementResult
    {
        $d instanceof UniversalSettlementData
            || throw new \InvalidArgumentException(
                self::class . ' expects UniversalSettlementData, got ' . $d::class
            );

        [$medium, $unit] = $this->mediumAndUnit($d->universalCalcType);

        return new UniversalSettlementResult(
            ...$this->singleMeterCosts(
                $d->rentStartDate,
                $d->rentFinishDate,
                $d->initialValueUniversal,
                $d->endValueUniversal,
                $d->universalPriceMonth,
                $d->universalPriceOne,
                $d->universalPriceAdd,
                $d->advancedPayments,
            ),
            input: $d,
            medium: $medium,
            unit: $unit,
        );
    }

    /** @return array{string, string} */
    private function mediumAndUnit(string $calcType): array
    {
        return match ($calcType) {
            'Vyúčtování spotřeby plynu' => ['Plyn', 'm³'],
            'Vyúčtování spotřeby vody' => ['Voda', 'm³'],
            'Vyúčtování stočného' => ['Splašková kanalizace', 'm³'],
            // No longer offered in the form, but old records may have it
            'Vyúčtování spotřeby elektřiny' => ['Elektřina', 'kWh'],
            default => ['Médium', 'm. j.'],
        };
    }
}
