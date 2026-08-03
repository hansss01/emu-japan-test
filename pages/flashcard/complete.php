<?php
// Mengambil ID dari parameter rute (sesuai pola framework kamu)
$cardId = $_GET['params'][0] ?? $params['id'] ?? null;

$userId = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 1;

if ($cardId) {
    $progressModel = new LearningProgressModel();
    $progressModel->complete($userId, 'flashcard', (int)$cardId);
}

// Ambil parameter untuk mempertahankan posisi index, level, dan shuffle
$level = $_GET['level'] ?? 'N5';
$index = $_GET['index'] ?? 0;
$shuffle = $_GET['shuffle'] ?? '0';

// Redirect kembali ke halaman flashcard dengan posisi yang sama
header("Location: " . url('flashcard?level=' . urlencode($level) . '&index=' . (int)$index . '&shuffle=' . urlencode($shuffle)));
exit;