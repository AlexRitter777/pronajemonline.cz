<?php
declare(strict_types=1);

namespace app\DTO;

final readonly class PropertyData
{

    public function __construct(

        public string $address,
        public string $type,
        public ?string $addInfo,
        public ?int $rentPayment,
        public ?int $servicesPayment,
        public ?int $electroPayment,
        public ?int $landlordId,
        public ?int $tenantId,
        public ?int $adminId,
        public ?int $elsSupplierId,
        public ?string $contractTill,

    ){}

    public static function fromArray(array $data): self
    {
        $data = self::normalizeData($data);

        return new self(
            address: $data['property_address'],
            type: $data['property_type'],
            addInfo: $data['property_add_info'] ?? null,
            rentPayment: self::toInt($data['property_rent_payment'] ?? null),
            servicesPayment: self::toInt($data['property_services_payment'] ?? null),
            electroPayment: self::toInt($data['property_electro_payment'] ?? null),
            landlordId: self::toInt($data['property_landlord'] ?? null),
            tenantId: self::toInt($data['property_tenant'] ?? null),
            adminId: self::toInt($data['property_admin'] ?? null),
            elsSupplierId: self::toInt($data['property_elsupplier'] ?? null),
            contractTill: $data['property_contract_till'] ?? null,
        );
    }

    /**
     * Values for the "property" table columns.
     */
    public function toDatabase(): array
    {
        return [
            'address' => $this->address,
            'type' => $this->type,
            'add_info' => $this->addInfo,
            'rent_payment' => $this->rentPayment,
            'services_payment' => $this->servicesPayment,
            'electro_payment' => $this->electroPayment,
            'landlord_id' => $this->landlordId,
            'tenant_id' => $this->tenantId,
            'admin_id' => $this->adminId,
            'elsupplier_id' => $this->elsSupplierId,
            'contract_till' => $this->contractTill ? (new \DateTime($this->contractTill))->format('Y-m-d') : null,
        ];
    }

    private static function toInt(mixed $value): ?int
    {
        return $value === null ? null : (int)$value;
    }


    protected static function normalizeData(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $value = trim($value);
                $data[$key] = ($value === '') ? null : $value;
            }
        }

        // Special handling for checkbox inputs and arrays later

        return $data;
    }

}