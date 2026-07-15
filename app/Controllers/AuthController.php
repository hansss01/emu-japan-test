<?php

class AuthController extends Controller
{
    public function login()
    {
        $this->render('auth', [

            'pageTitle' => 'Login'

        ]);
    }

    public function register()
    {
        $this->render('auth', [

            'pageTitle' => 'Register'

        ]);
    }
}