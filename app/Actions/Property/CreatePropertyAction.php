<?php

declare(strict_types=1);

namespace app\Actions\Property;

use app\DTO\PropertyData;
use app\Exceptions\RecordNotCreatedException;
use app\Models\Property;
use app\Services\Property\PropertyPersonsService;

final class CreatePropertyAction
{
    public function __construct(private PropertyPersonsService $personsService)
    {}

    public function execute(Property $property, PropertyData $data, int $userId): int
    {
        $this->personsService->assertBelongToUser($data, $userId);

        $propertyId = $property->saveAll($data->toDatabase() + [
            'user_id' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if(!$propertyId){
            throw new RecordNotCreatedException();
        }

        return (int)$propertyId;

    }

}
