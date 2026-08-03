<?php

$slug = $_GET['params'][0] ?? '';

$controller = new QuizController();

$controller->show($slug);