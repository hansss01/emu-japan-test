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

        echo $modelFile;
    
        die();
    
    }
    if (!file_exists($modelFile)) {
        die("Model '{$name}' tidak ditemukan.");
    }

    require_once $baseModel;
    require_once $modelFile;

    return new $name();
}


function renderBreadcrumb() {
    // Ambil path URL saat ini (misal: /emu-japan/dashboard/quiz)
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    // Potong folder utama project jika diletakkan di localhost/subdir
    // Ganti 'emu-japan' jika nama folder project-mu berbeda
    $projectDir = '/emu-japan';
    if (strpos($uri, $projectDir) === 0) {
        $uri = substr($uri, strlen($projectDir));
    }

    // Pecah path menjadi array berdasarkan karakter '/'
    $segments = array_filter(explode('/', $uri));
    
    // Jika berada di halaman root utama/dashboard dasar, buat breadcrumb default
    if (empty($segments) || (count($segments) === 1 && current($segments) === 'index.php')) {
        echo '
        <nav aria-label="breadcrumb" class="custom-breadcrumb-wrapper">
            <div class="container">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                    </li>
                </ol>
            </div>
        </nav>';
        return;
    }

    echo '<nav aria-label="breadcrumb" class="custom-breadcrumb-wrapper">';
    echo '<div class="container">';
    echo '<ol class="breadcrumb mb-0">';
    
    // Selalu mulai breadcrumb dengan link ke Dashboard / Home
    echo '<li class="breadcrumb-item"><a href="' . BASE_URL . '"><i class="bi bi-grid-1x2-fill me-1"></i> Dashboard</a></li>';

    $currentPath = '';
    $i = 1;
    $totalSegments = count($segments);

    foreach ($segments as $segment) {
        // Hilangkan ekstensi .php jika ada di URL untuk mempercantik nama
        $cleanSegment = str_replace('.php', '', $segment);
        // Ubah tanda hubung (-) atau (_) menjadi spasi dan jadikan huruf kapital di awal kata
        $displayName = ucwords(str_replace(['-', '_'], ' ', $cleanSegment));
        
        $currentPath .= '/' . $segment;

        if ($i === $totalSegments) {
            // Segment terakhir adalah halaman aktif saat ini (tidak bisa di-klik)
            echo '<li class="breadcrumb-item active" aria-current="page">' . $displayName . '</li>';
        } else {
            // Segment tengah yang mengarah ke level sebelumnya (bisa di-klik)
            echo '<li class="breadcrumb-item"><a href="' . BASE_URL . trim($currentPath, '/') . '">' . $displayName . '</a></li>';
        }
        $i++;
    }

    echo '</ol>';
    echo '</div>';
    echo '</nav>';
}/*
|--------------------------------------------------------------------------
| Score Badge Helper
|--------------------------------------------------------------------------
*/

function scoreBadgeClass(int $score): string
{
    if ($score >= 100) {
        return 'score-blue';
    }

    if ($score >= 80) {
        return 'score-green';
    }

    if ($score >= 70) {
        return 'score-yellow';
    }

    if ($score >= 60) {
        return 'score-orange';
    }

    return 'score-red';
}
