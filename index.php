<?php

require_once 'bootstrap.php';

require_once ROOT_PATH . '/routes.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = parse_url(BASE_URL, PHP_URL_PATH);

$uri = preg_replace(
    '#^' . preg_quote(rtrim($base, '/'), '#') . '#',
    '',
    $uri
);

Router::dispatch($uri);