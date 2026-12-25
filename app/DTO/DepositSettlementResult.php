<?php

declare(strict_types=1);

namespace app\DTO;

use app\DTO\Contracts\SettlementResult;

final readonly class DepositSettlementResult implements SettlementResult
{
    public function __construct(
        public DepositSettlementData $input,

        /** @var float[] item amounts from the tenant's point of view: přeplatek > 0, nedoplatek or damage < 0 */
        public array $itemAmounts,

        public float $additions,      // sum of positive items
        public float $deductions,     // sum of negative items as a positive number

        public float $balance,        //  >0 returned to the tenant, 0 vyrovnáno, <0 owed by the tenant
        public string $balanceText,   // 'Přeplatek' | 'Vyrovnáno' | 'Nedoplatek'
    ) {}
}
