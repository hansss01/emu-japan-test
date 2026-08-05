<?php

$userId = (int)($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 1);
$level  = $_GET['level'] ?? 'N5';

$progressModel  = model('LearningProgressModel');
$flashcardModel = model('FlashcardModel');

if (strtoupper($level) === 'ALL') {
    // Reset seluruh progress flashcard
    $progressModel->resetAllProgress($userId, 'flashcard');
} else {
    // Ambil ID flashcard berdasarkan level, lalu hapus progress-nya
    $itemIds = $flashcardModel->getItemIdsByLevel($level);
    $progressModel->resetByItemIds($userId, 'flashcard', $itemIds);
}

// Redirect kembali ke halaman flashcard dengan filter yang sesuai
Router::redirect('flashcard?level=' . urlencode($level) . '&status=all&index=0');