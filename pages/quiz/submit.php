<?php
$slug = $params['slug'] ?? null;

$controller = new QuizController();
$controller->submit($slug);