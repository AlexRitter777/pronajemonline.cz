<?php

namespace app\controllers;

use app\Support\AppModel;
use pronajem\base\Controller;
use pronajem\libs\CSRF;

class AppController extends Controller {

    public function __construct()
    {

        if(!is_user_logged_in()){
            throw new \Exception('Stránka není nalezená', 404);
        }

        CSRF::cleanup();

        new AppModel();
    }

}
