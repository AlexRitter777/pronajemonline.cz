<?php

declare(strict_types=1);

namespace DTO;

use app\DTO\Contracts\SettlementData;
use app\DTO\DepositSettlementData;
use app\DTO\ElectricitySettlementData;
use app\DTO\ServicesSettlementData;
use app\DTO\SettlementDataResolver;
use app\DTO\SimpleServicesSettlementData;
use app\DTO\TotalSettlementData;
use app\DTO\UniversalSettlementData;
use app\Enums\SettlementType;
use PHPUnit\Framework\TestCase;

/** Data read back from the database must equal the data that was submitted. */
final class SettlementDataRoundTripTest extends TestCase
{
    private const PARTIES = [
        'landlordName' => 'Jan Novák', 'landlordAddress' => 'Praha 1', 'accountNumber' => '123/0100',
        'propertyAddress' => 'Praha 2', 'propertyType' => 'Byt 2kk',
        'tenantName' => 'Eva Malá', 'tenantAddress' => 'Praha 3', 'adminName' => 'Správa s.r.o.',
        'pausalniNaklad' => ['Odpad', 'Výtah'], 'servicesCost' => ['1500.5', '1200'],
        'advancedPayments' => '2000.75', 'advancedPaymentsDesc' => 'leden–prosinec',
    ];

    public function test_simple_services(): void
    {
        $data = SimpleServicesSettlementData::fromArray(self::PARTIES + ['rentYearDate' => '2025']);

        $this->assertEquals($data, SimpleServicesSettlementData::fromDatabase($this->toRow($data)));
    }

    public function test_services(): void
    {
        $data = ServicesSettlementData::fromArray(self::PARTIES + [
            'calcStartDate' => '2025-01-01', 'calcFinishDate' => '2025-12-31',
            'rentStartDate' => '2025-02-01', 'rentFinishDate' => '2025-06-30',
            'appMeters' => ['ÚT (Ústřední topení)'], 'initialValue' => ['1'], 'endValue' => ['20.5'],
            'meterNumber' => ['42'], 'originMeterStart' => 'a', 'originMeterEnd' => 'b',
            'coefficientValue' => ['0.8', '0.9'],
            'constHotWaterPrice' => '1', 'constHeatingPrice' => '2', 'hotWaterPrice' => '3',
            'coldWaterPrice' => '4', 'coldForHotWaterPrice' => '5', 'heatingPrice' => '6',
            'changedHeatingCosts' => '7000', 'heatingYearSum' => '80',
            'servicesCostCorrection' => '9', 'hotWaterCorrection' => '10',
            'heatingCorrection' => '11', 'coldWaterCorrection' => '12',
        ]);

        $this->assertEquals($data, ServicesSettlementData::fromDatabase($this->toRow($data)));
    }

    public function test_electricity(): void
    {
        $data = ElectricitySettlementData::fromArray(self::PARTIES + [
            'supplierName' => 'PRE', 'rentStartDate' => '2025-01-01', 'rentFinishDate' => '2025-06-30',
            'initialValueOne' => '100.5', 'endValueOne' => '350.75', 'meterNumberOne' => 'T1',
            'originMeterStart' => 'a', 'originMeterEnd' => 'b',
            'electroPriceKWh' => '6.45', 'electroPriceMonth' => '150.5',
            'electroPriceAdd' => '99.9', 'electroPriceAddDesc' => 'faktura',
        ]);

        $this->assertEquals($data, ElectricitySettlementData::fromDatabase($this->toRow($data)));
    }

    /** Empty dates and descriptions must stay with their own item. */
    public function test_deposit(): void
    {
        $data = DepositSettlementData::fromArray(self::PARTIES + [
            'contractStartDate' => '2024-01-01', 'contractFinishDate' => '2025-06-30',
            'rentFinishReason' => 'Výpověď',
            'depositItems' => ['Vada/poškození', 'Nedoplatek nájemného', 'Jiný přeplatek'],
            'depositItemsPrice' => ['1500.5', '2000', '300'],
            'itemsStartDate' => ['', '2025-05-01', ''], 'itemsFinishDate' => ['', '2025-05-31', ''],
            'damageDesc' => ['Rozbité okno', '', 'Klíče'],
            'deposit' => '20000.5',
        ]);

        $restored = DepositSettlementData::fromDatabase($this->toRow($data));

        $this->assertEquals($data, $restored);
        $this->assertSame(['', '2025-05-01', ''], $restored->itemsStartDate);
        $this->assertSame(['Rozbité okno', '', 'Klíče'], $restored->damageDesc);
    }

    public function test_universal(): void
    {
        $data = UniversalSettlementData::fromArray(self::PARTIES + [
            'universalCalcType' => 'Vyúčtování spotřeby vody', 'universalSupplierName' => 'PVK',
            'rentStartDate' => '2025-01-01', 'rentFinishDate' => '2025-06-30',
            'initialValueUniversal' => '0', 'endValueUniversal' => '35.75', 'meterNumberUniversal' => '00A1',
            'originMeterStart' => 'a', 'originMeterEnd' => 'b',
            'universalPriceOne' => '6.45', 'universalPriceMonth' => '150.5',
            'universalPriceAdd' => '99.9', 'universalPriceAddDesc' => 'faktura',
            'advancedPayments' => '1200', 'advancedPaymentsDesc' => 'leden',
        ]);

        $this->assertEquals($data, UniversalSettlementData::fromDatabase($this->toRow($data)));
    }

    public function test_total(): void
    {
        $data = TotalSettlementData::fromArray(self::PARTIES + [
            'depositItems' => ['Vada/poškození', 'Nedoplatek nájemného'],
            'depositItemsPrice' => ['1500.5', '2000'],
            'itemsStartDate' => ['', '2025-05-01'], 'itemsFinishDate' => ['', '2025-05-31'],
            'damageDesc' => ['Rozbité okno', ''],
        ]);

        $restored = TotalSettlementData::fromDatabase($this->toRow($data));

        $this->assertEquals($data, $restored);
        $this->assertSame(['', '2025-05-01'], $restored->itemsStartDate);
    }

    public function test_simple_services_accepts_nullable_columns(): void
    {
        $data = (new SettlementDataResolver())->fromDatabase(SettlementType::EASY_SERVICES, [
            'tenant_name' => null, 'pausalni_naklad' => null, 'services_cost' => null, 'advanced_payments' => null,
        ]);

        $this->assertInstanceOf(SimpleServicesSettlementData::class, $data);
        $this->assertSame([], $data->servicesCost);
        $this->assertSame('', $data->tenantName);
    }

    /** Mimics SaveCalculationService + RedBean: ^-joined arrays, snake_case columns. */
    private function toRow(SettlementData $data): array
    {
        $row = [];
        foreach ($data->toArray() as $key => $value) {
            if (is_array($value)) {
                $value = '^' . implode('^', $value);
            } elseif ($value instanceof \DateTimeInterface) {
                $value = $value->format('Y-m-d');
            }
            $row[strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $key))] = $value;
        }

        return $row;
    }
}
