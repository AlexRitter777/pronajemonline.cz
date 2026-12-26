<?php

namespace app\Controllers\Ajax;

use app\Actions\Elsupplier\CreateElsupplierAction;
use app\Factories\ElsupplierDataFactory;
use app\Models\Elsupplier;
use DI\Attribute\Inject;
use pronajem\base\Controller;

class ElsuppliersController extends Controller
{
    #[Inject]
    private Elsupplier $elsupplier;

    #[Inject]
    private readonly ElsupplierDataFactory $dataFactory;

    #[Inject]
    private readonly CreateElsupplierAction $action;

    public function getList(): array
    {
        $userId = $_SESSION['user_id'];
        $term = $_GET['term']['term'] ?? '';

        if ($term === '') {
            echo json_encode([]);
            exit();
        }

        $elsuppliers = $this->elsupplier->getAllRecords(
            $term,
            ['name'],
            $userId
        );

        $result = [];

        foreach ($elsuppliers as $elsupplier) {
            $result[] = [
                'id' => $elsupplier['id'],
                'text' => $elsupplier['name'],
            ];
        }

        echo json_encode($result);
        exit();
    }

    public function getOneRecord(int $elsupplierId): never
    {
        $elsupplier = $this->elsupplier->getOneRecordById($elsupplierId, $_SESSION['user_id']);

        if (!$elsupplier) {
            throw new \Exception('Record not found.', 404);
        }

        echo json_encode($elsupplier);
        exit();
    }

    public function store(): never
    {
        $dto = $this->dataFactory->createFromArray(sanitize($_POST));
        $elsupplierId = $this->action->execute($dto, $_SESSION['user_id']);

        echo json_encode([
            'elsupplierID' => $elsupplierId,
            'elsupplierName' => $dto->name,
        ]);
        exit();
    }
}
