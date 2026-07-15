<?php

class Router
{
    /**
     * Menyimpan seluruh route
     */
    private static array $routes = [

        'GET'  => [],

        'POST' => []

    ];

    /**
     * GET Route
     */
    public static function get(string $uri, string $page)
    {
        self::$routes['GET'][trim($uri, '/')] = $page;
    }

    /**
     * POST Route
     */
    public static function post(string $uri, string $page)
    {
        self::$routes['POST'][trim($uri, '/')] = $page;
    }

    /**
     * Dispatch Route
     */
    public static function dispatch(string $uri)
    {
        $method = $_SERVER['REQUEST_METHOD'];

        $uri = trim($uri, '/');

        $routes = self::$routes[$method] ?? [];

        if (array_key_exists($uri, $routes)) {

            $file = ROOT_PATH . '/' . $routes[$uri];

            if (file_exists($file)) {

                require $file;

                return;
            }
        }

        self::error404();
    }

    /**
     * Redirect
     */
    public static function redirect(string $url)
    {
        header('Location: ' . BASE_URL . ltrim($url, '/'));

        exit;
    }

    /**
     * 404 Page
     */
    public static function error404()
    {
        http_response_code(404);

        $file = ROOT_PATH . '/includes/templates/error.php';

        if (file_exists($file)) {

            include $file;

        } else {

            echo "<h1>404 - Page Not Found</h1>";

        }

        exit;
    }
}