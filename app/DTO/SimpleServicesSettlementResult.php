<?php

declare(strict_types=1);

namespace app\DTO;

use app\DTO\Contracts\SettlementResult;

final readonly class SimpleServicesSettlementResult implements SettlementResult
{
    public function __construct(
        public SimpleServicesSettlementData $input,

        /** @var array{commonCosts: float, costsPerPeriod: float} year total and its monthly share */
        public array $servicesCostTotal,
        /** @var float[] monthly share of each expense */
        public array $oneCostPerPeriod,

        public float $balance,        //  >0 přeplatek, 0 vyrovnáno, <0 nedoplatek
        public string $balanceText,   // 'Přeplatek' | 'Vyrovnáno' | 'Nedoplatek'
    ) {}
}
