<?php

abstract class Controller
{
    /**
     * Render Template dengan Layout
     */
    protected function render(string $template, array $data = [], string $layout = 'app')
    {
        // Ekstrak data agar variabel (seperti $pageTitle, $pageTemplate) 
        // bisa dibaca langsung di file template, head, dan layout.
        extract($data);

        // 1. Cek dan load file template/view
        $templateFile = ROOT_PATH . '/includes/templates/' . ltrim($template, '/') . '.php';
        
        if (!file_exists($templateFile)) {
            die("Template '{$template}' tidak ditemukan di: {$templateFile}");
        }

        // Mulai output buffering untuk menangkap isi template
        ob_start();
        require $templateFile;
        $content = ob_get_clean(); // Masukkan HTML template ke variabel $content

        // 2. Cek dan load file layout utama (app, auth, dll)
        $layoutFile = ROOT_PATH . '/layouts/' . ltrim($layout, '/') . '.php';

        if (!file_exists($layoutFile)) {
            die("Layout '{$layout}' tidak ditemukan di: {$layoutFile}");
        }

        // Panggil layout (variabel $content dan variabel dari extract() akan masuk ke sini)
        require $layoutFile;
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