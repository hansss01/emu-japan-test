<?php
// Tangkap slug dari array $params yang dikirim oleh Router
$slug = $params['slug'] ?? null;

$controller = new QuizController();
$controller->show($slug);