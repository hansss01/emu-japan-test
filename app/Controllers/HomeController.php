<?php

class HomeController extends Controller
{
    public function index()
    {
        $this->render('dashboard', [

            'pageTitle' => 'EMU Japan',

            'showHero' => true,

            'showLearningMenu' => true,

            'showCommunity' => true,

            'showAnnouncement' => false,

            'showStatistics' => false,

            'showCTA' => false

        ]);
    }
}