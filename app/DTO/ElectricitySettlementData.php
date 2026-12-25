<?php

declare(strict_types=1);

namespace app\DTO;

use app\DTO\Concerns\CastsScalars;
use app\DTO\Contracts\SettlementData;
use DateTimeImmutable;

final readonly class ElectricitySettlementData implements SettlementData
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
        public ?string           $supplierName,
        public DateTimeImmutable $rentStartDate,
        public DateTimeImmutable $rentFinishDate,
        public float             $initialValueOne,
        public float             $endValueOne,
        public string            $meterNumberOne,
        public ?string           $originMeterStart,
        public ?string           $originMeterEnd,
        public float             $electroPriceKWh,
        public float             $electroPriceMonth,
        public float             $electroPriceAdd,
        public ?string           $electroPriceAddDesc,
        public float             $advancedPayments,
        public ?string           $advancedPaymentsDesc,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            landlordName:         $data['landlordName'],
            landlordAddress:      $data['landlordAddress'],
            accountNumber:        $data['accountNumber'] ?? null,
            propertyAddress:      $data['propertyAddress'],
            propertyType:         $data['propertyType'],
            tenantName:           $data['tenantName'],
            tenantAddress:        $data['tenantAddress'],
            supplierName:         $data['supplierName'] ?? null,
            rentStartDate:        new DateTimeImmutable($data['rentStartDate']),
            rentFinishDate:       new DateTimeImmutable($data['rentFinishDate']),
            initialValueOne:      self::toFloat($data['initialValueOne']),
            endValueOne:          self::toFloat($data['endValueOne']),
            meterNumberOne:       $data['meterNumberOne'],
            originMeterStart:     $data['originMeterStart'] ?? null,
            originMeterEnd:       $data['originMeterEnd'] ?? null,
            electroPriceKWh:      self::toFloat($data['electroPriceKWh'] ?? null),
            electroPriceMonth:    self::toFloat($data['electroPriceMonth'] ?? null),
            electroPriceAdd:      self::toFloat($data['electroPriceAdd'] ?? null),
            electroPriceAddDesc:  $data['electroPriceAddDesc'] ?? null,
            advancedPayments:     self::toFloat($data['advancedPayments'] ?? null),
            advancedPaymentsDesc: $data['advancedPaymentsDesc'] ?? null,
        );
    }

    /** Most columns of electrocalc are nullable, so old rows may contain NULLs. */
    public static function fromDatabase(array $data): self
    {
        return new self(
            landlordName:         $data['landlord_name'] ?? '',
            landlordAddress:      $data['landlord_address'] ?? '',
            accountNumber:        $data['account_number'] ?? null,
            propertyAddress:      $data['property_address'] ?? '',
            propertyType:         $data['property_type'] ?? '',
            tenantName:           $data['tenant_name'] ?? '',
            tenantAddress:        $data['tenant_address'] ?? '',
            supplierName:         $data['supplier_name'] ?? null,
            rentStartDate:        new DateTimeImmutable($data['rent_start_date']),
            rentFinishDate:       new DateTimeImmutable($data['rent_finish_date']),
            initialValueOne:      self::toFloat($data['initial_value_one'] ?? null),
            endValueOne:          self::toFloat($data['end_value_one'] ?? null),
            meterNumberOne:       $data['meter_number_one'] ?? '',
            originMeterStart:     $data['origin_meter_start'] ?? null,
            originMeterEnd:       $data['origin_meter_end'] ?? null,
            // RedBean turns electroPriceKWh into electro_price_k_wh
            electroPriceKWh:      self::toFloat($data['electro_price_k_wh'] ?? null),
            electroPriceMonth:    self::toFloat($data['electro_price_month'] ?? null),
            electroPriceAdd:      self::toFloat($data['electro_price_add'] ?? null),
            electroPriceAddDesc:  $data['electro_price_add_desc'] ?? null,
            advancedPayments:     self::toFloat($data['advanced_payments'] ?? null),
            advancedPaymentsDesc: $data['advanced_payments_desc'] ?? null,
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
            'supplierName' => $this->supplierName,
            'rentStartDate' => $this->rentStartDate,
            'rentFinishDate' => $this->rentFinishDate,
            'initialValueOne' => $this->initialValueOne,
            'endValueOne' => $this->endValueOne,
            'meterNumberOne' => $this->meterNumberOne,
            'originMeterStart' => $this->originMeterStart,
            'originMeterEnd' => $this->originMeterEnd,
            'electroPriceKWh' => $this->electroPriceKWh,
            'electroPriceMonth' => $this->electroPriceMonth,
            'electroPriceAdd' => $this->electroPriceAdd,
            'electroPriceAddDesc' => $this->electroPriceAddDesc,
            'advancedPayments' => $this->advancedPayments,
            'advancedPaymentsDesc' => $this->advancedPaymentsDesc,
        ];
    }
}
