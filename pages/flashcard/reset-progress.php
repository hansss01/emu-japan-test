<?php
// Pastikan user sudah login
$userId = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 1;
$selectedLevel = $_GET['level'] ?? 'N5';

// Lakukan reset progress di database
$progressModel = new LearningProgressModel();

if (strtoupper($selectedLevel) === 'ALL') {
    // Panggil method model untuk reset semua progress flashcard
    $progressModel->resetAllProgress($userId, 'flashcard');
} else {
    // Panggil method model untuk reset berdasarkan level tertentu
    $progressModel->resetProgressByLevel($userId, $selectedLevel);
}

// Redirect kembali ke halaman flashcard
header("Location: " . url('flashcard?level=' . urlencode($selectedLevel) . '&index=0'));
exit;