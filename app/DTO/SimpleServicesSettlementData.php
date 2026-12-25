<?php

declare(strict_types=1);

namespace app\DTO;

use app\DTO\Concerns\CastsScalars;
use app\DTO\Contracts\SettlementData;

final readonly class SimpleServicesSettlementData implements SettlementData
{
    use CastsScalars;

    public function __construct(
        public string  $landlordName,
        public string  $landlordAddress,
        public ?string $accountNumber,
        public string  $propertyAddress,
        public string  $propertyType,
        public string  $tenantName,
        public string  $tenantAddress,
        public ?string $adminName,
        public int     $rentYearDate,
        /** @var string[] */
        public array   $pausalniNaklad,
        /** @var float[] */
        public array   $servicesCost,
        public float   $advancedPayments,
        public ?string $advancedPaymentsDesc,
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
            adminName:            $data['adminName'] ?? null,
            rentYearDate:         self::toInt($data['rentYearDate']),
            pausalniNaklad:       $data['pausalniNaklad'],
            servicesCost:         self::toFloatArray($data['servicesCost']),
            advancedPayments:     self::toFloat($data['advancedPayments'] ?? null),
            advancedPaymentsDesc: $data['advancedPaymentsDesc'] ?? null,
        );
    }

    /** Almost every column of easyservicescalc is nullable, so old rows may contain NULLs. */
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
            adminName:            $data['admin_name'] ?? null,
            rentYearDate:         self::toInt($data['rent_year_date'] ?? null),
            pausalniNaklad:       self::explodeField($data['pausalni_naklad'] ?? ''),
            servicesCost:         self::explodeFloats($data['services_cost'] ?? ''),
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
            'adminName' => $this->adminName,
            'rentYearDate' => $this->rentYearDate,
            'pausalniNaklad' => $this->pausalniNaklad,
            'servicesCost' => $this->servicesCost,
            'advancedPayments' => $this->advancedPayments,
            'advancedPaymentsDesc' => $this->advancedPaymentsDesc,
        ];
    }
}
