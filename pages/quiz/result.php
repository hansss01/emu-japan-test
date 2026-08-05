<?php

$controller = new QuizController();

$controller->result(
    $params['slug'],
    $params['attemptId']
);