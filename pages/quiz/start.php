<?php
// Mengambil slug dari query string ?slug=...
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    die("Error: Slug kuis tidak ditemukan.");
}

$controller = new QuizController();
$controller->start($slug);