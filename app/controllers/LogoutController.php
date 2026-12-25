<?php

namespace app\controllers;

use app\Models\User;
use pronajem\base\Controller;

class LogoutController extends Controller
{

    public function logout()
    {
        $user = new User();
        $user->logout();

        redirect('/login');
    }

}
