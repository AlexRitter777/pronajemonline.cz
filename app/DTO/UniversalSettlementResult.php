<?php

declare(strict_types=1);

namespace app\DTO;

use app\DTO\Contracts\SettlementResult;

final readonly class UniversalSettlementResult implements SettlementResult
{
    public function __construct(
        public UniversalSettlementData $input,

        public string $medium,        // 'Plyn' | 'Voda' | ...
        public string $unit,          // 'm³' | 'kWh'

        public float $rentMonths,
        public float $consumption,    // in $unit

        public float $monthlyTotal,   // rentMonths × price per month
        public float $consumptionTotal, // consumption × price per unit

        /** @var array{commonCosts: float, costsPerPeriod: float} period total and its monthly share */
        public array $allCostsTotal,

        public float $balance,        //  >0 přeplatek, 0 vyrovnáno, <0 nedoplatek
        public string $balanceText,   // 'Přeplatek' | 'Vyrovnáno' | 'Nedoplatek'
    ) {}
}
