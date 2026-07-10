<?php

require_once 'bootstrap.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

/*
|--------------------------------------------------
| Hilangkan folder project
|--------------------------------------------------
*/

$base = parse_url(BASE_URL, PHP_URL_PATH);

$uri = preg_replace('#^' . preg_quote(rtrim($base, '/'), '#') . '#', '', $uri);

Router::dispatch($uri);

exit;