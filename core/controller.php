<?php

class Controller
{
    /**
     * Render View
     */
    protected function view($template, $data = [])
    {
        View::make($template, $data);
    }

    /**
     * Redirect
     */
    protected function redirect($url)
    {
        header("Location: " . BASE_URL . ltrim($url, '/'));
        exit;
    }

    /**
     * JSON Response
     */
    protected function json($data)
    {
        header('Content-Type: application/json');

        echo json_encode($data);

        exit;
    }
}