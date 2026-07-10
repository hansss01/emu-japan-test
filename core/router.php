<?php

class Router
{
    /**
     * Daftar route
     */
    private static array $routes = [];

    /**
     * Menambahkan route
     */
    public static function get(string $uri, string $page): void
    {
        self::$routes[$uri] = $page;
    }

    /**
     * Menjalankan route
     */
    public static function dispatch(string $uri): void
    {
        $uri = trim($uri, '/');

        if ($uri === '') {
            $uri = '/';
        }

        if (isset(self::$routes[$uri])) {

            require root(self::$routes[$uri]);

            return;
        }

        require root('includes/templates/error.php');
    }

    /**
     * Redirect
     */
    public static function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . ltrim($url, '/'));
        exit;
    }
}