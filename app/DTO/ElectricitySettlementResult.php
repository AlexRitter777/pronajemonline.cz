<?php

declare(strict_types=1);

namespace app\DTO;

use app\DTO\Contracts\SettlementResult;

final readonly class ElectricitySettlementResult implements SettlementResult
{
    public function __construct(
        public ElectricitySettlementData $input,

        public float $rentMonths,
        public float $consumption,    // kWh

        public float $monthlyTotal,   // rentMonths × price per month
        public float $consumptionTotal, // consumption × price per kWh

        /** @var array{commonCosts: float, costsPerPeriod: float} period total and its monthly share */
        public array $allCostsTotal,

        public float $balance,        //  >0 přeplatek, 0 vyrovnáno, <0 nedoplatek
        public string $balanceText,   // 'Přeplatek' | 'Vyrovnáno' | 'Nedoplatek'
    ) {}
}
