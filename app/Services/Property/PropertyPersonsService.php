<?php

declare(strict_types=1);

namespace app\Services\Property;

use app\DTO\PropertyData;
use app\Exceptions\PersonNotFoundException;
use app\Models\Admin;
use app\Models\Elsupplier;
use app\Models\Landlord;
use app\Models\Tenant;

/**
 * Persons linked to a property. Works only with records owned by the given user.
 */
final class PropertyPersonsService
{
    public function __construct(
        private Landlord $landlord,
        private Tenant $tenant,
        private Admin $admin,
        private Elsupplier $elsupplier,
    ) {}

    /**
     * Names of the linked persons.
     *
     * @param array<string, mixed> $ids entity => record id, e.g. ['landlord' => 5]
     * @return array<string, array{id: int, name: string}> only persons which exist and belong to the user
     */
    public function getLinkedPersons(array $ids, int $userId): array
    {
        $persons = [];

        foreach ($this->models() as $entity => $model) {
            $id = (int)($ids[$entity] ?? 0);

            if ($id === 0) {
                continue;
            }

            $name = $model->getRecordsByIds([$id], $userId)[$id] ?? null;

            if ($name !== null) {
                $persons[$entity] = ['id' => $id, 'name' => $name];
            }
        }

        return $persons;
    }

    /**
     * @throws PersonNotFoundException if a linked person does not exist or belongs to another user
     */
    public function assertBelongToUser(PropertyData $data, int $userId): void
    {
        $ids = array_filter([
            'landlord' => $data->landlordId,
            'tenant' => $data->tenantId,
            'admin' => $data->adminId,
            'elsupplier' => $data->elsSupplierId,
        ], static fn (?int $id): bool => $id !== null);

        if (array_diff_key($ids, $this->getLinkedPersons($ids, $userId))) {
            throw new PersonNotFoundException('Vybraná osoba nebyla nalezena, vyberte ji prosím znovu ze seznamu.');
        }
    }

    private function models(): array
    {
        return [
            'landlord' => $this->landlord,
            'tenant' => $this->tenant,
            'admin' => $this->admin,
            'elsupplier' => $this->elsupplier,
        ];
    }
}
