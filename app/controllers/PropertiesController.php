<?php

namespace app\controllers;

use app\actions\Property\CreatePropertyAction;
use app\actions\Property\DestroyPropertyAction;
use app\actions\Property\UpdatePropertyAction;
use app\DTO\PropertyData;
use app\Exceptions\PersonNotFoundException;
use app\Exceptions\RecordNotCreatedException;
use app\Exceptions\RecordNotFoundException;
use app\Exceptions\RecordNotUpdatedException;
use app\Models\Property;
use app\Models\Tenant;
use app\Services\Property\PropertyPersonsService;
use app\validation\Core\ErrorBag;
use app\validation\Validators\PropertyValidator;
use DI\Attribute\Inject;
use pronajem\base\Controller;
use pronajem\libs\CSRF;
use RedBeanPHP\OODBBean;

class PropertiesController extends Controller {

    #[Inject]
    private Property $property;

    #[Inject]
    private Tenant $tenant;

    #[Inject]
    private ErrorBag $errorBag;

    #[Inject]
    private PropertyValidator $validator;

    #[Inject]
    private PropertyPersonsService $personsService;

    #[Inject]
    private CreatePropertyAction $createPropertyAction;

    #[Inject]
    private UpdatePropertyAction $updatePropertyAction;

    #[Inject]
    private DestroyPropertyAction $destroyPropertyAction;


    public function index(){

        $userID = $_SESSION['user_id'];

        $this->setMeta('Nemovitosti', 'Seznam nemovitostí');

        // Older properties have no created_at, the id keeps their order stable
        $result = $this->property->getPaginatedRecords(10, null, [], $userID, 'ORDER BY created_at DESC, id DESC');

        $properties = $result->records;
        $pagination = $result->pagination;

        $tenantIds = array_filter(array_column($properties, 'tenant_id'));

        $tenantIds = array_values($tenantIds);

        $tenant = $this->tenant->getRecordsByIds($tenantIds, $userID);

        $token = CSRF::createCsrfToken();

        $this->set(compact('properties', 'tenant', 'pagination', 'token'));

    }

    public function show(int $propertyId){

        $property = $this->findPropertyOrRedirect($propertyId);

        $persons = $this->personsService->getLinkedPersons($this->personIds($property), $_SESSION['user_id']);

        $tokenInput = CSRF::createCsrfInput();

        $this->setMeta($property->address, 'Karta nemovitosti');
        $this->set(compact('property', 'persons', 'tokenInput'));

    }

    public function create(){

        [$errors, $old] = $this->errorBag->getErrors();
        $persons = $this->personsService->getLinkedPersons($this->oldPersonIds($old), $_SESSION['user_id']);
        $tokenInput = CSRF::createCsrfInput();
        $this->setMeta('Nová nemovitost', 'Založení nové nemovitosti');
        $this->set(compact( 'tokenInput', 'errors', 'old', 'persons'));

    }

    // Save new property
    /**
     * @throws RecordNotCreatedException
     */
    public function store(){

        $data = $this->validator->validate(sanitize($_POST));

        try {
            $propertyId = $this->createPropertyAction->execute(
                $this->property,
                PropertyData::fromArray($data),
                $_SESSION['user_id']
            );
        } catch (PersonNotFoundException $e) {
            $this->errorBag->setErrors([$e->getMessage()], $data);
            redirect('/properties/create');
        }

        flash('success', 'Nemovitost byla úspěšně vytvořena.', 'success');
        redirect("/properties/{$propertyId}");

    }

    public function edit(int $propertyId){

        [$errors, $old] = $this->errorBag->getErrors();

        $property = $this->findPropertyOrRedirect($propertyId);

        // After a failed validation show the submitted persons, even if some of them were cleared
        $personIds = $old ? $this->oldPersonIds($old) : $this->personIds($property);
        $persons = $this->personsService->getLinkedPersons($personIds, $_SESSION['user_id']);

        $tokenInput = CSRF::createCsrfInput();

        $this->setMeta($property->address . ' - editace', 'Karta nemovitosti');
        $this->set(compact('property', 'persons', 'tokenInput', 'errors', 'old'));

    }

    // Save edited property
    /**
     * @throws RecordNotUpdatedException
     */
    public function update(int $propertyId){

        $data = $this->validator->validate(sanitize($_POST));

        try {
            $this->updatePropertyAction->execute(
                $this->property,
                PropertyData::fromArray($data),
                $propertyId,
                $_SESSION['user_id']
            );
        } catch (RecordNotFoundException $e) {
            flash('error', $e->getMessage(), 'error');
            redirect('/properties');
        } catch (PersonNotFoundException $e) {
            $this->errorBag->setErrors([$e->getMessage()], $data);
            redirect("/properties/{$propertyId}/edit");
        }

        flash('success', 'Nemovitost byla úspěšně upravena.', 'success');
        redirect("/properties/{$propertyId}");

    }

    // Delete property
    public function destroy(){

        try {
            $this->destroyPropertyAction->execute(
                $this->property,
                (int)($_POST['property'] ?? 0),
                $_SESSION['user_id']
            );
            flash('success', 'Nemovitost byla úspěšně smazána.', 'success');
        } catch (RecordNotFoundException $e) {
            flash('error', $e->getMessage(), 'error');
        }

        redirect('/properties');

    }

    private function findPropertyOrRedirect(int $propertyId): OODBBean
    {
        $property = $this->property->getOneRecordById($propertyId, $_SESSION['user_id']);

        if(!$property) {
            flash('error', 'Nepodařilo se najít nemovitost!', 'error');
            redirect('/properties');
        }

        return $property;
    }

    private function personIds(OODBBean $property): array
    {
        return [
            'landlord' => $property->landlord_id,
            'tenant' => $property->tenant_id,
            'admin' => $property->admin_id,
            'elsupplier' => $property->elsupplier_id,
        ];
    }

    private function oldPersonIds(array $old): array
    {
        return [
            'landlord' => $old['property_landlord'] ?? null,
            'tenant' => $old['property_tenant'] ?? null,
            'admin' => $old['property_admin'] ?? null,
            'elsupplier' => $old['property_elsupplier'] ?? null,
        ];
    }

}
