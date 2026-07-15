<?php

class DictionaryController extends Controller
{
    public function index()
    {
        View::render('list', [

            'pageTitle' => 'Dictionary'

        ]);
    }
}