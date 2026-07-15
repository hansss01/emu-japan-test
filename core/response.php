<?php

class Response
{
    /**
     * Redirect
     */
    public static function redirect($url)
    {
        header("Location: " . BASE_URL . ltrim($url,'/'));

        exit;
    }

    /**
     * JSON
     */
    public static function json($data)
    {
        header('Content-Type: application/json');

        echo json_encode($data);

        exit;
    }

    /**
     * Status Code
     */
    public static function status($code)
    {
        http_response_code($code);
    }
}