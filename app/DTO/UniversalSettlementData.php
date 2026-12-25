<?php

declare(strict_types=1);

namespace app\DTO;

use app\DTO\Concerns\CastsScalars;
use app\DTO\Contracts\SettlementData;
use DateTimeImmutable;

final readonly class UniversalSettlementData implements SettlementData
{
    use CastsScalars;

    public function __construct(
        public string            $landlordName,
        public string            $landlordAddress,
        public ?string           $accountNumber,
        public string            $propertyAddress,
        public string            $propertyType,
        public string            $tenantName,
        public string            $tenantAddress,
        public string            $universalCalcType,
        public ?string           $universalSupplierName,
        public DateTimeImmutable $rentStartDate,
        public DateTimeImmutable $rentFinishDate,
        public float             $initialValueUniversal,
        public float             $endValueUniversal,
        public string            $meterNumberUniversal,
        public ?string           $originMeterStart,
        public ?string           $originMeterEnd,
        public float             $universalPriceOne,
        public float             $universalPriceMonth,
        public float             $universalPriceAdd,
        public ?string           $universalPriceAddDesc,
        public float             $advancedPayments,
        public ?string           $advancedPaymentsDesc,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            landlordName:          $data['landlordName'],
            landlordAddress:       $data['landlordAddress'],
            accountNumber:         $data['accountNumber'] ?? null,
            propertyAddress:       $data['propertyAddress'],
            propertyType:          $data['propertyType'],
            tenantName:            $data['tenantName'],
            tenantAddress:         $data['tenantAddress'],
            universalCalcType:     $data['universalCalcType'],
            universalSupplierName: $data['universalSupplierName'] ?? null,
            rentStartDate:         new DateTimeImmutable($data['rentStartDate']),
            rentFinishDate:        new DateTimeImmutable($data['rentFinishDate']),
            initialValueUniversal: self::toFloat($data['initialValueUniversal']),
            endValueUniversal:     self::toFloat($data['endValueUniversal']),
            meterNumberUniversal:  $data['meterNumberUniversal'],
            originMeterStart:      $data['originMeterStart'] ?? null,
            originMeterEnd:        $data['originMeterEnd'] ?? null,
            universalPriceOne:     self::toFloat($data['universalPriceOne'] ?? null),
            universalPriceMonth:   self::toFloat($data['universalPriceMonth'] ?? null),
            universalPriceAdd:     self::toFloat($data['universalPriceAdd'] ?? null),
            universalPriceAddDesc: $data['universalPriceAddDesc'] ?? null,
            advancedPayments:      self::toFloat($data['advancedPayments'] ?? null),
            advancedPaymentsDesc:  $data['advancedPaymentsDesc'] ?? null,
        );
    }

    /** Most columns of universalcalc are nullable, so old rows may contain NULLs. */
    public static function fromDatabase(array $data): self
    {
        return new self(
            landlordName:          $data['landlord_name'] ?? '',
            landlordAddress:       $data['landlord_address'] ?? '',
            accountNumber:         $data['account_number'] ?? null,
            propertyAddress:       $data['property_address'] ?? '',
            propertyType:          $data['property_type'] ?? '',
            tenantName:            $data['tenant_name'] ?? '',
            tenantAddress:         $data['tenant_address'] ?? '',
            universalCalcType:     $data['universal_calc_type'] ?? '',
            universalSupplierName: $data['universal_supplier_name'] ?? null,
            rentStartDate:         new DateTimeImmutable($data['rent_start_date']),
            rentFinishDate:        new DateTimeImmutable($data['rent_finish_date']),
            initialValueUniversal: self::toFloat($data['initial_value_universal'] ?? null),
            endValueUniversal:     self::toFloat($data['end_value_universal'] ?? null),
            meterNumberUniversal:  $data['meter_number_universal'] ?? '',
            originMeterStart:      $data['origin_meter_start'] ?? null,
            originMeterEnd:        $data['origin_meter_end'] ?? null,
            universalPriceOne:     self::toFloat($data['universal_price_one'] ?? null),
            universalPriceMonth:   self::toFloat($data['universal_price_month'] ?? null),
            universalPriceAdd:     self::toFloat($data['universal_price_add'] ?? null),
            universalPriceAddDesc: $data['universal_price_add_desc'] ?? null,
            advancedPayments:      self::toFloat($data['advanced_payments'] ?? null),
            advancedPaymentsDesc:  $data['advanced_payments_desc'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'landlordName' => $this->landlordName,
            'landlordAddress' => $this->landlordAddress,
            'accountNumber' => $this->accountNumber,
            'propertyAddress' => $this->propertyAddress,
            'propertyType' => $this->propertyType,
            'tenantName' => $this->tenantName,
            'tenantAddress' => $this->tenantAddress,
            'universalCalcType' => $this->universalCalcType,
            'universalSupplierName' => $this->universalSupplierName,
            'rentStartDate' => $this->rentStartDate,
            'rentFinishDate' => $this->rentFinishDate,
            'initialValueUniversal' => $this->initialValueUniversal,
            'endValueUniversal' => $this->endValueUniversal,
            'meterNumberUniversal' => $this->meterNumberUniversal,
            'originMeterStart' => $this->originMeterStart,
            'originMeterEnd' => $this->originMeterEnd,
            'universalPriceOne' => $this->universalPriceOne,
            'universalPriceMonth' => $this->universalPriceMonth,
            'universalPriceAdd' => $this->universalPriceAdd,
            'universalPriceAddDesc' => $this->universalPriceAddDesc,
            'advancedPayments' => $this->advancedPayments,
            'advancedPaymentsDesc' => $this->advancedPaymentsDesc,
        ];
    }
}
