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
     * Dispatch Route dengan Dukungan Parameter Dynamic
     */
    public static function dispatch(string $uri)
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = trim($uri, '/');
        $routes = self::$routes[$method] ?? [];

        /*
        |------------------------------------------
        | Exact Route (Rute Statis)
        |------------------------------------------
        */
        if (isset($routes[$uri])) {
            $file = ROOT_PATH . '/' . $routes[$uri];
            if (file_exists($file)) {
                require $file;
                return;
            }
        }

        /*
        |------------------------------------------
        | Dynamic Route (Rute Parameter)
        |------------------------------------------
        */
        foreach ($routes as $route => $file) {
            // Mengubah {param} menjadi regex ([^/]+)
            $pattern = preg_replace(
                '#\{([a-zA-Z0-9_]+)\}#',
                '([^/]+)',
                trim($route, '/')
            );

            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                // Hapus elemen pertama karena itu berisi full match string
                array_shift($matches);

                // Ekstrak nama kunci dari route asli (misal: {slug}, {attemptId})
                preg_match_all('/\{([a-zA-Z0-9_]+)\}/', $route, $keys);

                $params = [];
                foreach ($keys[1] as $i => $key) {
                    $params[$key] = $matches[$i] ?? null;
                }

                // Masukkan ke superglobal $_GET untuk kompatibilitas jika dibutuhkan
                $_GET['params'] = $matches;

                $fullPath = ROOT_PATH . '/' . $file;
                if (file_exists($fullPath)) {
                    require $fullPath;
                    return;
                }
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