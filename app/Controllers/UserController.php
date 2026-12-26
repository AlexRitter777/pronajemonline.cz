<?php

namespace app\Controllers;

use app\Models\User;
use app\Support\Validation\Validation;
use Exception;
use pronajem\base\Controller;

class UserController extends Controller
{

    // All pages of this controller are for guests
    public $layout = 'guest';

    public function login()
    {
        $this->setMeta(
            'Přihlášení | Vyúčtováno!',
            'Přihlaste se do aplikace Vyúčtováno! a spravujte vyúčtování služeb, elektřiny a kauce pro své nájemníky.'
        );
        // "/" shows the same form, so search engines are pointed to one address
        $this->set(['canonicalPath' => 'login']);
    }



    public function resetPassword(){

        $this->setMeta('Zapomenuté heslo', 'Zapomenuté heslo' );

    }



    /**
     * @throws Exception
     */
    public function sendPasswordResetLink(){

        if(empty($_POST['userEmail'])){
            redirect('/login');
        }

        $email = $_POST['userEmail'];

        $user = new User();
        $resetUser = $user->findUserByEmail($email);

        if ($resetUser && $user->isUserActiveByEmail($email)){

            $user->deleteUserToken($resetUser[0]['id'],'usertokensreset');

            [$selector, $validator, $token] = $user->generateTokens();

            if($user->insertResetPasswordToken($resetUser[0]['id'], $selector, $validator, 60)){

                $user->sendPasswordResetCode($email, $token);
                $_SESSION['link_sent'] = true;
                redirect('send-link-success');

            }else{
                throw new Exception('Chyba zápisu do DB!', 500);
            }


        }else{
            redirect('/login');
        }

    }


    public function passwordResetLinkVerify(){


        if(!isset($_GET['reset_code'])){
            redirect('/login');
        }


        $resetCode = $_GET['reset_code'];

        $user = new User();

        $resetUser = $user->verifyResetToken($resetCode);

        if($resetUser){
            $_SESSION['reset_user_id'] = $resetUser[0]['id'];
            $_SESSION['password_reset_form'] = true;
            redirect('new-password-form');


        }else{

            $_SESSION['password_reset_result'] = 'Odkaz pro resetování hesla není validní!';
            redirect('password-reset-result');

        }


    }

    public function sentResetLinkSuccess(){

        if(!isset($_SESSION['link_sent'])){
            redirect('/login');
        }

        unset($_SESSION['link_sent']);

        $this->setMeta('Zapomenuté heslo');

    }



    public function passwordResetResult(){

        if (!isset($_SESSION['password_reset_result'])){
            redirect('/login');
        }

        $passwordResetResult = $_SESSION['password_reset_result'];

        $this->set(compact('passwordResetResult'));

        unset($_SESSION['password_reset_result']);

        $this->setMeta('Zapomenuté heslo');

    }

    public function passwordResetForm(){


        if(!isset($_SESSION['password_reset_form'])){
            redirect('/login');
        }

        unset($_SESSION['password_reset_form']);

        $this->setMeta('Zapomenuté heslo');

    }


    /**
     * @throws Exception
     */
    public function changePassword(){

        if(!isset($_SESSION['reset_user_id'])){
            redirect('/login');
        }

        if(!isset($_POST['userPassword'])){
            redirect('/login');
        }

        $resetUserId = $_SESSION['reset_user_id'];
        $newPassword = $_POST['userPassword'];
        $user = new User();

        if ($user->changePassword($resetUserId, $newPassword)) {

            $user->deleteUserToken($resetUserId, 'usertokensreset');

            $resetUser = $user->findUserById($resetUserId);

            unset($_SESSION['reset_user_id']);

            $_SESSION['password_reset_result'] = 'Vaše heslo bylo úspěšně změněno!';

            $user->sendResetPasswordConfirmation($resetUser->email);

            redirect('password-reset-result');

        } else {
            throw new Exception('Chyba zapisu do DB!', 500);
        }


    }



    public function authorize(){

        if($_POST && !empty($_POST['userEmail'] && !empty($_POST['userPassword']))) {
            $userEmail = $_POST['userEmail'];
            $userPassword = $_POST['userPassword'];
            $rememberMe = isset($_POST['remember_me']);
        } else {

            redirect('/login');

        }

        $user = new User();

        if (!$user->login($userEmail, $userPassword, $rememberMe)){

            redirect('/login');

        }

        redirect('/dashboard');


    }



    public function registration()
    {
        $this->setMeta(
            'Registrace | Vyúčtováno!',
            'Zaregistrujte se do aplikace Vyúčtováno! a připravte vyúčtování služeb, elektřiny a kauce pro své nájemníky.'
        );
        $this->set(['canonicalPath' => 'registration']);
    }



    /**
     * @throws Exception
     */
    public function register()
    {

        // The form is checked by ajax before submitting, the server must not rely on that
        $data = [];
        foreach (['userName', 'userEmail', 'userPassword', 'userPasswordRepeat'] as $field) {
            $data[$field] = is_string($_POST[$field] ?? null) ? $_POST[$field] : '';
        }

        $validation = new Validation();
        $validation->load($data);
        $validation->validateRegister();

        if (!$validation->data['success']) {
            flash('registration', implode('<br>', array_map('htmlspecialchars', $validation->data['errors'])), 'error');
            redirect('/registration');
        }

        $userEmail = $data['userEmail'];

        $user = new User();

        // Only a not activated account can exist here, registration starts again
        $user->deleteUserByEmail($userEmail);

        $activationCode = $user->activationCodeGen();

        if (!$user->registerUser($userEmail, $data['userName'], $data['userPassword'], $activationCode)) {
            throw new Exception('Chyba registrace!', 500);
        }

        $user->sendActivationCode($userEmail, $activationCode);
        $_SESSION['activation_email'] = $userEmail;

        redirect('/activation-link-sent');

    }



    public function activationLinkSent()
    {

        if (empty($_SESSION['activation_email'])) {
            redirect('/registration');
        }

        $this->setMeta('Registrace uživatele');

    }



    /**
     * @throws Exception
     */
    public function resendActivationLink()
    {

        if (empty($_SESSION['activation_email'])) {
            redirect('/registration');
        }

        $userEmail = $_SESSION['activation_email'];
        $user = new User();

        if (!$user->isUserExist($userEmail)) {
            unset($_SESSION['activation_email']);
            redirect('/registration');
        }

        if ($user->isUserActiveByEmail($userEmail)) {
            unset($_SESSION['activation_email']);
            redirect('/login');
        }

        $activationCode = $user->activationCodeGen();

        if (!$user->updateActivationCode($userEmail, $activationCode)) {
            throw new Exception('Chyba zápisu do DB!', 500);
        }

        $user->sendActivationCode($userEmail, $activationCode);

        flash('activation', 'E-mail byl znovu odeslán.', 'success');
        redirect('/activation-link-sent');

    }



    public function activate()
    {

        $email = $_GET['email'] ?? '';
        $activationCode = $_GET['activation_code'] ?? '';

        if (!is_string($email) || !is_string($activationCode) || !$email || !$activationCode) {
            redirect('/registration');
        }

        $user = new User();

        if ($user->isUserActiveByEmail($email)) {
            redirect('/login');
        }

        $newUser = $user->findUnverifiedUser($activationCode, $email);

        if ($newUser && $user->activateUser($newUser[0]['id'])) {

            unset($_SESSION['activation_email']);
            $user->sendRegisterConfirmation($email);
            $_SESSION['activation_result'] = true;

        } else {
            $_SESSION['activation_result'] = false;
        }

        redirect('/activation-result');

    }



    public function activationResult()
    {

        if (!isset($_SESSION['activation_result'])) {
            redirect('/login');
        }

        $isActivated = $_SESSION['activation_result'];

        unset($_SESSION['activation_result']);

        $this->set(compact('isActivated'));

        $this->setMeta('Dokončení registrace');

    }



    /**
     * Changes password via ajax request from user account settings
     *
     * @throws Exception
     */
    public function changePasswordAjax()
    {

        $userId = $_SESSION['user_id'];
        $currentPassword = $_POST['password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $newPasswordRepeat = $_POST['new_password_repeat'] ?? '';

        $user = new User();
        $currentUser = $user->findUserById($userId);

        // Keys are ids of the form fields
        $errors = [];

        if (!$user->checkUserPassword($currentUser->email, $currentPassword)) {
            $errors['password'] = 'Zadali jste nesprávné stávající heslo!';
        } elseif (mb_strlen($newPassword) < 8 || mb_strlen($newPassword) > 50) {
            $errors['new_password'] = 'Nové heslo musí mít 8 až 50 znaků!';
        } elseif ($newPassword !== $newPasswordRepeat) {
            $errors['new_password_repeat'] = 'Zadaná nová hesla musí být stejná!';
        } elseif ($newPassword === $currentPassword) {
            $errors['new_password'] = 'Nové heslo se musí lišit od stávajícího!';
        }

        if ($errors) {
            echo json_encode(['success' => false, 'errors' => $errors]);
            die();
        }

        if (!$user->changePassword($userId, $newPassword)) {
            throw new Exception('Chyba zápisu do DB!', 500);
        }

        $user->sendResetPasswordConfirmation($currentUser->email);

        echo json_encode(['success' => true]);
        die();

    }

}
