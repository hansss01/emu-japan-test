<?php

class QuizController extends Controller
{
    public function index()
    {
        $this->render('list', [

            'pageTitle' => 'Quiz'

        ]);
    }
}