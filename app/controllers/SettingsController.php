<?php

namespace app\controllers;

use app\Models\User;
use app\validation\Core\ErrorBag;
use app\validation\Validators\SettingsValidator;
use DI\Attribute\Inject;
use Exception;
use pronajem\base\Controller;
use pronajem\libs\CSRF;

class SettingsController extends Controller
{

    #[Inject]
    private ErrorBag $errorBag;

    #[Inject]
    private SettingsValidator $validator;

    #[Inject]
    private User $user;

    public function index()
    {
        [$errors, $old] = $this->errorBag->getErrors();
        $tokenInput = CSRF::createCsrfInput();

        $userName = $_SESSION['username'];
        $userEmail = $_SESSION['useremail'];

        $this->setMeta('Nastavení uživatele', 'Změna jména a hesla uživatele');
        $this->set(compact('userName', 'userEmail', 'tokenInput', 'errors', 'old'));
    }

    /**
     * @throws Exception
     */
    public function update()
    {
        checkCsrfOrRedirect($_POST['token'] ?? '');

        $data = $this->validator->validate(sanitize($_POST));

        if (!$this->user->changeUserName($_SESSION['user_id'], $data['user_name'])) {
            throw new Exception('Chyba zápisu do DB!', 500);
        }

        $_SESSION['username'] = $data['user_name'];

        flash('success', 'Nastavení bylo úspěšně uloženo.', 'success');
        redirect('/settings');
    }

}
