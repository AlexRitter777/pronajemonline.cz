<?php

declare(strict_types=1);

namespace Calculators;

use app\DTO\DepositSettlementData;
use app\DTO\DepositSettlementResult;
use app\DTO\ServicesSettlementData;
use app\Support\Calculators\CalculatorFactory;
use app\Support\Calculators\DepositSettlementCalculator;
use app\Support\Services;
use PHPUnit\Framework\TestCase;

final class DepositSettlementCalculatorTest extends TestCase
{
    public function test_factory_creates_calculator_for_deposit(): void
    {
        $this->assertInstanceOf(DepositSettlementCalculator::class, CalculatorFactory::create('deposit'));
    }

    public function test_overpayments_are_added_and_arrears_deducted(): void
    {
        $result = $this->calculate('20000.50', [
            'Přeplatek z vyúčtování služeb' => '1200.25',
            'Nedoplatek z vyúčtování spotřeby elektřiny' => '1500',
            'Jiný přeplatek' => '100',
            'Jiný nedoplatek' => '300.75',
            'Vada/poškození' => '5000',
        ]);

        $this->assertSame([1200.25, -1500.0, 100.0, -300.75, -5000.0], $result->itemAmounts);
        $this->assertEqualsWithDelta(1300.25, $result->additions, 0.001);
        $this->assertEqualsWithDelta(6800.75, $result->deductions, 0.001);
        $this->assertEqualsWithDelta(14500.00, $result->balance, 0.001);
        $this->assertSame('Přeplatek', $result->balanceText);
    }

    /** The old formula looked for "Váda" and added the damage to the deposit. */
    public function test_damage_is_deducted(): void
    {
        $result = $this->calculate('10000', ['Vada/poškození' => '12000']);

        $this->assertEqualsWithDelta(-2000.0, $result->balance, 0.001);
        $this->assertSame('Nedoplatek', $result->balanceText);
    }

    public function test_settled(): void
    {
        $result = $this->calculate('0.3', ['Nedoplatek nájemného' => '0.1', 'Jiný nedoplatek' => '0.2']);

        $this->assertEqualsWithDelta(0.0, $result->balance, 0.001);
        $this->assertSame('Vyrovnáno', $result->balanceText);
    }

    /** Every item offered in the form: only "přeplatek" is in the tenant's favour. */
    public function test_sign_of_every_offered_item(): void
    {
        $items = (new \ReflectionClass(Services::class))->getDefaultProperties()['depositItems'];
        $this->assertNotEmpty($items);

        foreach ($items as $item) {
            $expected = preg_match('/přeplatek/iu', $item) ? 100.0 : -100.0;
            $this->assertSame([$expected], $this->calculate('0', [$item => '100'])->itemAmounts, $item);
        }
    }

    public function test_rejects_other_settlement_data(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $other = (new \ReflectionClass(ServicesSettlementData::class))->newInstanceWithoutConstructor();
        (new DepositSettlementCalculator())->calculate($other);
    }

    private function calculate(string $deposit, array $items): DepositSettlementResult
    {
        return (new DepositSettlementCalculator())->calculate(DepositSettlementData::fromArray([
            'landlordName' => 'x', 'landlordAddress' => 'x',
            'propertyAddress' => 'x', 'propertyType' => 'x',
            'tenantName' => 'x', 'tenantAddress' => 'x',
            'contractStartDate' => '2024-01-01', 'contractFinishDate' => '2025-06-30',
            'depositItems' => array_keys($items), 'depositItemsPrice' => array_values($items),
            'deposit' => $deposit,
        ]));
    }
}
