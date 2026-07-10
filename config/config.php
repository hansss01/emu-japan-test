<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : config.php
 * Deskripsi   : Konfigurasi utama aplikasi
 * Author      : Raihan
 * ============================================================
 */

date_default_timezone_set('Asia/Jakarta');

// ============================================================
// Informasi Aplikasi
// ============================================================

define('APP_NAME', 'EMU Japan');

define('APP_VERSION', '1.0.0');

define('APP_AUTHOR', 'LearnWith.Emu');

define('APP_DESCRIPTION', 'Website Pembelajaran Bahasa Jepang Dasar');


// ============================================================
// URL
// ============================================================

define('BASE_URL', 'http://localhost:8080/emu-japan/');

define('APP_PATH', dirname(__DIR__));
// ============================================================
// Folder Upload
// ============================================================

define('UPLOAD_PATH', 'assets/uploads/');

define('PROFILE_PATH', 'assets/uploads/profile/');

define('MATERIAL_PATH', 'assets/uploads/materials/');

define('VOCABULARY_PATH', 'assets/uploads/vocabulary/');

define('FLASHCARD_PATH', 'assets/uploads/flashcard/');


// ============================================================
// Pengaturan Default
// ============================================================

define('DEFAULT_LANGUAGE', 'id');

define('DEFAULT_LEVEL', 'N5');

define('ITEMS_PER_PAGE', 10);


// ============================================================
// Status
// ============================================================

define('APP_DEBUG', true);

?>