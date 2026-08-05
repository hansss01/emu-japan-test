<?php

$controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->verify();
} else {
    $controller->verifyPage();
}