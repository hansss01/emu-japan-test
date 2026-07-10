<?php

class Page
{
    public static function render(array $config): void
    {
        // Metadata halaman
        $GLOBALS['pageTitle'] = $config['title'] ?? 'EMU Japan';

        $GLOBALS['pageDescription'] = $config['description'] ?? '';

        $GLOBALS['pageHeading'] = $config['heading'] ?? '';

        // Data untuk template
        if (!empty($config['data'])) {

            extract($config['data']);

        }

        // Template
        $template = $config['template'] ?? 'base.php';

        include template($template);
    }
}