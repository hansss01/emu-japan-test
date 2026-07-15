<?php

class ConversationController extends Controller
{
    public function index()
    {
        $this->render('list', [

            'pageTitle' => 'Conversation'

        ]);
    }
}