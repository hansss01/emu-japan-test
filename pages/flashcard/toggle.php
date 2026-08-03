<?php
// pages/flashcard/toggle.php
require_once __DIR__ . '/../../controllers/FlashcardController.php';

$controller = new FlashcardController();
$controller->toggleLearned();