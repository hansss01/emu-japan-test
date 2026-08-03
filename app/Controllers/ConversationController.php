<?php

class ConversationController extends Controller
{
    private ConversationModel $conversationModel;

    public function __construct()
    {
        $this->conversationModel = model('ConversationModel');
    }

    public function index()
    {
        $pageTitle = "Percakapan";

        $categories = $this->conversationModel->getConversationTree();

        $overall = $this->conversationModel->overallProgress();

        $this->render('conversation', [
            'pageTitle'  => $pageTitle,
            'categories' => $categories,
            'overall'    => $overall
        ]);
    }
}