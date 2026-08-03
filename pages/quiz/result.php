<?php 
$id = $_GET['params'][0] ?? '';

$controller = new QuizController();
$controller->result($id);