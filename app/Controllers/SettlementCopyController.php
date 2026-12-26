<?php

declare(strict_types=1);

namespace app\Controllers;

use app\Support\SettlementHelper;
use wolfy\base\Controller;
use wolfy\libs\CSRF;

class SettlementCopyController extends Controller
{
    /** Shows the create form filled from a saved settlement. The copy is saved as a new record by SettlementController::store(). */
    public function create(int $settlementId): void
    {
        $settlementType = SettlementHelper::resolveType();
        $settlement = SettlementHelper::find($settlementType, $settlementId, (int) $_SESSION['user_id']);

        $data = SettlementHelper::formData($settlementType, $settlement);
        $formType = $settlementType->value;
        $settlementFormPath = "/forms/{$formType}-form.php";
        $formAction = '/settlements/store';
        $tokenInput = CSRF::createCsrfInput();
        $isEdit = false;
        $isCopy = true;

        $this->setMeta($settlementType->label() . ' – kopie');
        $this->set(compact('settlementFormPath', 'formType', 'formAction', 'tokenInput', 'data', 'isEdit', 'isCopy'));
    }
}
