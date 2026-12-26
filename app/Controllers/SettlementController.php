<?php

namespace app\Controllers;

use app\DTO\SettlementDataResolver;
use app\DTO\Contracts\SettlementData;
use app\Enums\SettlementType;
use app\Enums\SortOrder;
use app\Models\DepositSettlement;
use app\Models\SimpleServicesSettlement;
use app\Models\ElectricitySettlement;
use app\Models\ServicesSettlement;
use app\Models\TotalSettlement;
use app\Models\UniversalSettlement;
use app\Services\Calculations\SaveCalculationService;
use app\Support\Calculators\CalculatorFactory;
use DI\Attribute\Inject;
use DateTimeInterface;
use pronajem\base\Controller;
use pronajem\libs\CSRF;

class SettlementController extends Controller
{

    #[Inject]
    private readonly ServicesSettlement $servicesSettlement;

    #[Inject]
    private readonly SimpleServicesSettlement $simpleSettlement;

    #[Inject]
    private readonly ElectricitySettlement $electricitySettlement;

    #[Inject]
    private readonly UniversalSettlement $universalSettlement;

    #[Inject]
    private readonly TotalSettlement $totalSettlement;

    #[Inject]
    private readonly DepositSettlement $depositSettlement;

    #[Inject]
    private readonly SaveCalculationService $saveCalculationService;

    #[Inject]
    private readonly SettlementDataResolver  $dataResolver;


    public function index()
    {
        $this->setMeta('Vyúčtování', 'Seznam uložených vyúčtování');


        $userID = $_SESSION['user_id'];


        // Get available settlement types
        $settlementTypes = SettlementType::options();

        // Get the selected settlement type or default fallback
        $settlementTypeEnum = SettlementType::tryFrom($_GET['type'] ?? 'services');
        $settlementEntity = $settlementTypeEnum->entity();
        $settlementType = $settlementTypeEnum;

        // Get the selected sort order or default fallback
        $sortOrder = SortOrder::tryFrom($_GET['ordered'] ?? 'crt-down')->sql();

        $result = $this->$settlementEntity->getPaginatedRecords(
            perPage: 10,
            userId: $userID,
            orderBy: $sortOrder,
        );

        $settlements = $result->records;
        $pagination = $result->pagination;

        $token = CSRF::createCsrfToken();

        $this->set(compact('settlements', 'settlementType', 'pagination',  'token', 'settlementTypes'));

    }

    public function create()
    {
        if(empty($_GET['type'])){
            redirect('/settlements');
        }

        $settlementType = SettlementType::tryFrom($_GET['type']);

        if($settlementType === null) {
            redirect('/settlements');
        }

        $this->setMeta($settlementType->label());

        $formType = $settlementType->value;

        $settlementFormPath = "/forms/{$formType}-form.php";
        $formAction = '/settlements/store';
        $tokenInput = CSRF::createCsrfInput();
        $data = [];
        $isEdit = false;

        $this->set(compact('settlementFormPath', 'formType', 'formAction', 'tokenInput', 'data', 'isEdit'));


    }


    public function store()
    {

        $data = sanitize($_POST);

        $userID = $_SESSION['user_id'];

        $settlementType = SettlementType::tryFrom($data['formType']);

        if($settlementType === null){
            redirectBack();
        }

        $this->setMeta($settlementType->label());

        $settlementData = $this->dataResolver->formArray($settlementType, $data);

        $calculator = CalculatorFactory::create($settlementType->value);

        $forSaving = $settlementData->toArray();

        $result = $calculator->calculate($settlementData);

        $id = $this->saveCalculationService
            ->saveCalculation($this->{$settlementType->entity()}, $forSaving, $result->balance, $userID);

        redirect('/settlements/' . $id . '?type=' . $settlementType->value);

    }


    public function edit(int $settlementId): void
    {
        $settlementType = $this->resolveSettlementType();
        $settlement = $this->findSettlement($settlementType, $settlementId);
        $settlementData = $this->dataResolver->fromDatabase($settlementType, $settlement);

        $data = $this->prepareFormData($settlementData);
        $formType = $settlementType->value;
        $settlementFormPath = "/forms/{$formType}-form.php";
        $formAction = "/settlements/{$settlementId}/update?type={$formType}";
        $tokenInput = CSRF::createCsrfInput();
        $isEdit = true;

        $this->setMeta($settlementType->label() . ' – úprava');
        $this->set(compact(
            'settlementFormPath',
            'formType',
            'formAction',
            'tokenInput',
            'data',
            'isEdit',
            'settlementId'
        ));
    }

    public function update(int $settlementId): void
    {
        $settlementType = $this->resolveSettlementType();
        $this->findSettlement($settlementType, $settlementId);

        $data = sanitize($_POST);
        $postedType = SettlementType::tryFrom($data['formType'] ?? '');

        if ($postedType !== $settlementType) {
            throw new \InvalidArgumentException('Settlement type does not match the edited record.');
        }

        $settlementData = $this->dataResolver->formArray($settlementType, $data);
        $calculator = CalculatorFactory::create($settlementType->value);
        $result = $calculator->calculate($settlementData);

        $updatedId = $this->saveCalculationService->updateCalculation(
            $this->{$settlementType->entity()},
            $settlementData->toArray(),
            $result->balance,
            $settlementId,
            (int) $_SESSION['user_id']
        );

        if ($updatedId === null) {
            flash('error', 'Vyúčtování se nepodařilo upravit.', 'error');
            redirect('/settlements');
        }

        flash('success', 'Vyúčtování bylo úspěšně upraveno.', 'success');
        redirect("/settlements/{$updatedId}?type={$settlementType->value}");
    }

    public function show(int $settlementId){

        $settlementType = $this->resolveSettlementType();
        $settlement = $this->findSettlement($settlementType, $settlementId);

        $settlementData = $this->dataResolver->fromDatabase($settlementType, $settlement);

        $calculator = CalculatorFactory::create($settlementType->value);

        $result = $calculator->calculate($settlementData);

        $this->setMeta($settlementType->label());

        $settlementCalcPath = "/calculations/{$settlementType->value}-calc.php";

        $this->set(compact('result', 'settlementCalcPath', 'settlementId', 'settlementType'));

    }

    public function destroy(): void
    {
        if(empty($_POST['settlement'])){
            flash('error', 'Něco se nepovedlo, zkuste to prosím znovu.', 'error');
            redirect('/settlements');
        }

        [$settlementType, $settlementId] = explode(':', $_POST['settlement']);

        $userId = $_SESSION['user_id'];

        $settlementTypeEnum = SettlementType::tryFrom($settlementType);

        if($settlementTypeEnum === null){
            flash('error', 'Něco se nepovedlo, zkuste to prosím znovu.', 'error');
            redirect('/settlements');
        }

        $settlementEntity = $settlementTypeEnum->entity();

        $recordDeleted = $this->$settlementEntity->deleteOneRecordbyIdAndUserId($settlementId, $userId);

        if($recordDeleted){
            flash('success', 'Vyúčtování bylo úspěšně smazáno.', 'success');
            redirect('/settlements?type=' . $settlementTypeEnum->value);
        } else {
            flash('error', 'Nepodařilo se najít vyúčtování!', 'error');
            redirect();
        }

    }

    private function resolveSettlementType(): SettlementType
    {
        $settlementType = SettlementType::tryFrom($_GET['type'] ?? '');

        if ($settlementType === null) {
            flash('error', 'Neznámý typ vyúčtování.', 'error');
            redirect('/settlements');
        }

        return $settlementType;
    }

    private function findSettlement(SettlementType $type, int $settlementId): array
    {
        $entity = $type->entity();
        $settlement = $this->$entity->getOneRecordAsArray(
            (string) $settlementId,
            (int) $_SESSION['user_id']
        );

        if ($settlement === null) {
            flash('error', 'Vyúčtování nebylo nalezeno.', 'error');
            redirect('/settlements');
        }

        return $settlement;
    }

    private function prepareFormData(SettlementData $settlementData): array
    {
        $data = $settlementData->toArray();

        foreach ($data as $key => $value) {
            if ($value instanceof DateTimeInterface) {
                $data[$key] = $value->format('Y-m-d');
            }
        }

        return $data;
    }


}
