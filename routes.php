<?php

Router::get('', 'pages/home/index.php');

/*
|--------------------------------------------------------------------------
| MATERIAL
|--------------------------------------------------------------------------
*/

Router::get('materials', 'pages/materials/index.php');
Router::get('materials/{slug}', 'pages/materials/show.php');
Router::post('materials/{slug}/complete', 'pages/materials/complete.php');

/*
|--------------------------------------------------------------------------
| QUIZ
|--------------------------------------------------------------------------
*/

Router::get('quiz', 'pages/quiz/index.php');

// ---> TARUH DI SINI (PALING ATAS UNTUK URUSAN SLUG) <---
Router::get('quiz/start', 'pages/quiz/start.php');

// Rute submit
Router::post('quiz/{slug}/submit', 'pages/quiz/submit.php');

// Rute detail/preview (Taruh di bawah start)
Router::get('quiz/{slug}', 'pages/quiz/show.php');


// Reset Progress (Jika ada fitur ini)
Router::post('quiz/reset-progress', 'pages/quiz/reset-progress.php');

/*
|--------------------------------------------------------------------------
| CONVERSATION
|--------------------------------------------------------------------------
*/

Router::get('conversation', 'pages/conversation/index.php');
Router::get('conversation/{id}', 'pages/conversation/show.php');
Router::post('conversation/{id}/complete', 'pages/conversation/complete.php');

/*
|--------------------------------------------------------------------------
| DICTIONARY
|--------------------------------------------------------------------------
*/

Router::get('dictionary', 'pages/dictionary/index.php');

/*
|--------------------------------------------------------------------------
| FAQ
|--------------------------------------------------------------------------
*/

Router::get('faq', 'pages/faq/index.php');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Router::get('login', 'pages/auth/login.php');
Router::get('register', 'pages/auth/register.php');
Router::get('profile', 'pages/auth/profile.php');

/*
|--------------------------------------------------------------------------
| CHARACTER
|--------------------------------------------------------------------------
*/

Router::get('huruf-hiragana', 'pages/characters/hiragana.php');
Router::get('huruf-katakana', 'pages/characters/katakana.php');

/*
|--------------------------------------------------------------------------
| FLASHCARD
|--------------------------------------------------------------------------
*/

Router::get('flashcard', 'pages/flashcard/index.php');
Router::post('flashcard/{id}/complete', 'pages/flashcard/complete.php');
Router::post('flashcard/reset-progress', 'pages/flashcard/reset-progress.php');