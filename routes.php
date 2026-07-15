<?php

Router::get('', 'pages/home/index.php');

Router::get('materials', 'pages/materials/index.php');

Router::get('quiz', 'pages/quiz/index.php');

Router::get('flashcard', 'pages/flashcard/index.php');

Router::get('dictionary', 'pages/dictionary/index.php');

Router::get('conversation', 'pages/conversation/index.php');

Router::get('faq', 'pages/faq/index.php');

Router::get('login', 'pages/auth/login.php');

Router::get('register', 'pages/auth/register.php');

Router::get('profile', 'pages/auth/profile.php');

Router::get(
    'materials/{slug}',
    'pages/materials/show.php'
);