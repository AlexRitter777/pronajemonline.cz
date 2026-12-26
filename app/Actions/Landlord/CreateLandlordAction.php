<?php

namespace app\Actions\Landlord;

use app\Models\Landlord;
use app\DTO\LandlordData;
use app\DTO\TenantData;
use app\Services\Person\CreatePersonService;

class CreateLandlordAction
{
    public function __construct(private Landlord $landlord, private CreatePersonService $createPersonService)
    {
    }

    public function execute(LandlordData $data, string $userId): string
    {
        return $this->createPersonService->create($data, $this->landlord, $userId);
    }

}