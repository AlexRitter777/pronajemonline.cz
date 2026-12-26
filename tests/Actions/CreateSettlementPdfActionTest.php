<?php

declare(strict_types=1);

namespace Actions;

use app\Actions\Settlement\CreateSettlementPdfAction;
use app\DTO\SettlementDataResolver;
use app\Enums\SettlementType;
use app\Support\Calculators\CalculatorFactory;
use app\Support\PdfRenderer;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class CreateSettlementPdfActionTest extends TestCase
{
    private const DATA = [
        'landlordName' => 'Jan Novák', 'landlordAddress' => 'Praha 1', 'accountNumber' => '123/0100',
        'propertyAddress' => 'Praha 2', 'propertyType' => 'Byt 2kk',
        'tenantName' => 'Eva Malá', 'tenantAddress' => 'Praha 3',
        'pausalniNaklad' => ['Odpad', 'Výtah'], 'servicesCost' => ['1500.5', '1200'], 'advancedPayments' => '2000.75',
        'rentStartDate' => '2025-02-01', 'rentFinishDate' => '2025-06-30', 'rentYearDate' => '2025',
        // services
        'calcStartDate' => '2025-01-01', 'calcFinishDate' => '2025-12-31',
        'appMeters' => ['SUV (Studená voda)', 'ÚT (Ústřední topení)'],
        'initialValue' => ['1', '1'], 'endValue' => ['12.345', '20.5'], 'meterNumber' => ['1', '2'],
        'coldWaterPrice' => '120', 'changedHeatingCosts' => '7000', 'heatingYearSum' => '80', 'heatingCorrection' => '5',
        // electricity
        'initialValueOne' => '100', 'endValueOne' => '350', 'meterNumberOne' => 'T1', 'electroPriceKWh' => '6.45',
        // universal
        'universalCalcType' => 'Vyúčtování spotřeby vody',
        'initialValueUniversal' => '0', 'endValueUniversal' => '35.75', 'meterNumberUniversal' => 'V1', 'universalPriceOne' => '6.45',
        // deposit and summary
        'contractStartDate' => '2024-01-01', 'contractFinishDate' => '2025-06-30', 'deposit' => '20000',
        'depositItems' => ['Nedoplatek nájemného', 'Vada/poškození'], 'depositItemsPrice' => ['2000', '1500'],
        'itemsStartDate' => ['2025-05-01', ''], 'itemsFinishDate' => ['2025-05-31', ''], 'damageDesc' => ['', 'Okno'],
    ];

    /** @dataProvider types */
    public function test_creates_pdf(string $type, string $fileName): void
    {
        $settlementType = SettlementType::from($type);
        $data = (new SettlementDataResolver())->formArray($settlementType, self::DATA);
        $result = CalculatorFactory::create($type)->calculate($data);

        $file = (new CreateSettlementPdfAction(new PdfRenderer()))
            ->execute($settlementType, $result, new DateTimeImmutable('2026-01-15'));

        $this->assertSame($fileName, $file->name);
        $this->assertStringStartsWith('%PDF-', $file->content);
    }

    public static function types(): array
    {
        return [
            ['services', 'vyuctovani-sluzeb-eva-mala.pdf'],
            ['simple-services', 'zjednodusene-vyuctovani-sluzeb-eva-mala.pdf'],
            ['electro', 'vyuctovani-spotreby-elektriny-eva-mala.pdf'],
            ['universal', 'vyuctovani-spotreby-vody-eva-mala.pdf'],
            ['deposit', 'vyuctovani-kauce-eva-mala.pdf'],
            ['total', 'souhrnne-vyuctovani-eva-mala.pdf'],
        ];
    }
}
