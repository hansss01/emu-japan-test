<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : functions.php
 * Deskripsi   : Global Helper Functions
 * Author      : Raihan
 * Version     : 1.0.0
 * ============================================================
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/database.php';

/* ============================================================
   SECURITY
============================================================ */

/**
 * Membersihkan input pengguna
 */
function sanitize($data)
{
    global $conn;

    return htmlspecialchars(
        mysqli_real_escape_string($conn, trim($data)),
        ENT_QUOTES,
        'UTF-8'
    );
}

/**
 * Escape output HTML
 */
function e($text)
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}


/* ============================================================
   URL HELPER
============================================================ */

/**
 * Asset URL
 */
function asset($path = '')
{
    return BASE_URL . 'assets/' . ltrim($path, '/');
}

/**
 * Redirect
 */
function redirect($url)
{
    header("Location: " . BASE_URL . ltrim($url, '/'));
    exit;
}


/* ============================================================
   AUTH
============================================================ */

/**
 * Cek login
 */
function isLoggedIn()
{
    return isset($_SESSION['user']['is_login']) &&
           $_SESSION['user']['is_login'] === true;
}

/**
 * Cek admin
 */
function isAdmin()
{
    return isLoggedIn() &&
           ($_SESSION['user']['role'] ?? '') === 'admin';
}


/* ============================================================
   PATH HELPER
============================================================ */

/**
 * Root Path
 */
function root($path = '')
{
    return ROOT_PATH . '/' . ltrim($path, '/');
}

/**
 * Component Path
 */
function component($path = '')
{
    return root('includes/components/' . ltrim($path, '/'));
}

/**
 * Template Path
 */
function template($path = '')
{
    return root('includes/templates/' . ltrim($path, '/'));
}

/**
 * Dashboard/Home Section
 */
function home($path = '')
{
    return root('includes/home/' . ltrim($path, '/'));
}

/**
 * Include Path
 */
function includePath($path = '')
{
    return root('includes/' . ltrim($path, '/'));
}

/**
 * Layout Path
 */
function layout($path = '')
{
    return root('layouts/' . ltrim($path, '/'));
}

/**
 * Page Path
 */
function page($path = '')
{
    return root('pages/' . ltrim($path, '/'));
}

/**
 * Include Data
 */
function data($path)
{
    return ROOT_PATH . '/includes/data/' . ltrim($path, '/');
}

/**
 * =====================================================
 * URL Helper
 * =====================================================
 */

function url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

/**
 * ==================================================
 * Load Model
 * ==================================================
 */

 
function model(string $name)
{
    $baseModel = ROOT_PATH . '/app/Models/Model.php';
    $modelFile = ROOT_PATH . '/app/Models/' . $name . '.php';

    if (!file_exists($baseModel)) {
        die("Base Model tidak ditemukan.");
    }

    if (!file_exists($modelFile)) {
        die("Model '{$name}' tidak ditemukan.");
    }

    require_once $baseModel;
    require_once $modelFile;

    return new $name();
}
