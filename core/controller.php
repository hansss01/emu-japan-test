<?php

abstract class Controller
{
    /**
     * Render Template
     */
    protected function render(string $template, array $data = [])
    {
        View::render($template, $data);
    }

    /**
     * Load Model
     */
    protected function model(string $model)
    {
        return new $model();
    }

    /**
     * Redirect
     */
    protected function redirect(string $url)
    {
        Router::redirect($url);
    }

    /**
     * Request
     */
    protected function request()
    {
        return new Request();
    }

    /**
     * Response
     */
    protected function response()
    {
        return new Response();
    }
}