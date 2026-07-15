<?php

class ProfileController extends Controller
{
    public function index()
    {
        View::render('auth', [

            'pageTitle' => 'Profile'

        ]);
    }
}