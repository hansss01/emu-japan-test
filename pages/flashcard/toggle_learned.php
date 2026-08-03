<?php
// pages/flashcard/toggle.php (atau sesuaikan path routernya)
require_once __DIR__ . '/../../controllers/FlashcardController.php';

$controller = new FlashcardController();
$controller->toggleLearned();