<?php

class CharacterController extends Controller
{
    private CharacterModel $character;

    public function __construct()
    {
        $this->character = model('CharacterModel');
    }

    public function hiragana()
    {
        $pageTitle = "Huruf Hiragana";
    
        $pageTemplate = "character";
    
        $groups = $this->character->getGrouped('hiragana');
    
        $this->render(
            'character',
            compact(
                'pageTitle',
                'pageTemplate',
                'groups'
            )
        );
    }

    public function katakana()
    {
        $pageTitle = "Huruf Katakana";

        $groups = $this->character->getGrouped('katakana');

        $this->render(
            'character',
            compact(
                'pageTitle',
                'groups'
            )
        );
    }
}