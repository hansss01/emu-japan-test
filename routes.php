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
| QUIZ ROUTES
|--------------------------------------------------------------------------
*/
Router::get('quiz', 'pages/quiz/index.php');

Router::get('quiz/start/{slug}', 'pages/quiz/start.php');

// Rute dengan 2 parameter (harus di atas rute dengan 1 parameter!)
Router::get(
    'quiz/{slug}/result/{attemptId}',
    'pages/quiz/result.php'
);

// Rute statis khusus POST
Router::post(
    'quiz/reset-progress',
    'pages/quiz/reset-progress.php'
);

// Rute baru untuk menangani expired attempt via JavaScript / Beacon / Timeout
Router::post(
    'quiz/{slug}/expire',
    'pages/quiz/expire.php'
);

// Rute dengan 1 parameter (paling bawah di antara rute quiz dinamis lainnya)
Router::get('quiz/{slug}', 'pages/quiz/show.php');

Router::post(
    'quiz/{slug}/submit',
    'pages/quiz/submit.php'
);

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

Router::get('flashcard/reset-progress', 'pages/flashcard/reset-progress.php');
Router::post('flashcard/reset-progress', 'pages/flashcard/reset-progress.php');