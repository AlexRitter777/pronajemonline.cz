<?php

namespace app\controllers\Ajax;

use app\controllers\AppController;
use app\Support\validation\Validation;
use pronajem\base\Controller;

class FormValidatorController extends Controller {

    public function servicesValidationAction() {

        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateServices();
        echo json_encode($validate->data);


        die();

    }

    public function easyservicesvalidationAction() {

        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateEasyServices();
        echo json_encode($validate->data);


        die();

    }


    public function electrovalidationAction() {

        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateElectro();
        echo json_encode($validate->data);


        die();

    }

    public function depositvalidationAction() {

        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateDeposit();
        echo json_encode($validate->data);


        die();

    }

    public function totalvalidationAction() {

        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateTotal();
        echo json_encode($validate->data);


        die();

    }


    public function universalvalidationAction() {

        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateUniversal();
        echo json_encode($validate->data);


        die();

    }

    public function validateRegistrationForm(){
        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateRegister();
        echo json_encode($validate->data);

        die();

    }


    public function validateAuthorizationForm(){
        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateAuthorization();
        echo json_encode($validate->data);

        die();

    }

    public function validateResetPasswordForm(){
        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateSendresetlink();
        echo json_encode($validate->data);

        die();

    }

    public function validateChangePasswordForm(){
        $data = $_POST;
        $validate = new Validation();
        $validate->load($data);
        $validate->validateChangepassword();
        echo json_encode($validate->data);

        die();

    }

}
