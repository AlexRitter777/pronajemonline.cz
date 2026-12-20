<?php

namespace app\Middleware;

final class Guest
{

    public function handle()
    {
        if(is_user_logged_in()){
            redirect('/dashboard');
        }
    }

}