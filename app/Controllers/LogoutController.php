<?php

namespace app\Controllers;

use app\Models\User;
use wolfy\base\Controller;

class LogoutController extends Controller
{

    public function logout()
    {
        $user = new User();
        $user->logout();

        redirect('/login');
    }

}
