<?php
$currentCardId   = $card['id'] ?? 0;
$currentLevel    = $selectedLevel ?? 'N5';
$currentIndexNum = $currentIndex ?? 0;
$currentStatus   = $selectedStatus ?? 'all';
$currentShuffle  = !empty($isShuffle) ? '1' : '0';

// Buat query string umum untuk mempertahankan filter saat navigasi
$queryString = '&level=' . urlencode($currentLevel) . '&status=' . urlencode($currentStatus) . '&shuffle=' . $currentShuffle;
?>

<?php if ($card): ?>
    <div id="cardStateMeta" data-card-id="<?= $currentCardId ?>"></div>
    
    <!-- Wrapper & Flashcard 3D Flip -->
    <div class="flashcard-wrapper mb-4">
        <div id="flashcard" class="flashcard">
            
            <!-- SISI DEPAN (FRONT) -->
            <div class="flashcard-face flashcard-front d-flex flex-column justify-content-between align-items-center text-center p-4">


                <div class="my-auto">
                    <h1 class="kanji-display-front mb-0"><?= e($card['kanji']) ?></h1>
                </div>

                <div class="text-muted small">
                    <i class="bi bi-arrow-repeat me-1"></i> Klik kartu untuk melihat arti & cara baca
                </div>
            </div>

            <!-- SISI BELAKANG (BACK) -->
            <div class="flashcard-face flashcard-back d-flex flex-column justify-content-between p-4 text-start">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1 rounded-pill fw-semibold">Detail Kanji</span>
                    <h3 class="kanji-title-back mb-0"><?= e($card['kanji']) ?></h3>
                </div>

                <div class="my-auto py-2">
                    <div class="mb-3">
                        <span class="text-muted small text-uppercase fw-bold d-block mb-1">Arti / Makna</span>
                        <div class="meaning-badge text-truncate"><?= e($card['meaning'] ?? '-') ?></div>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <div class="info-card p-2.5">
                                <span class="info-label text-muted fw-bold">Onyomi</span>
                                <span class="info-value text-secondary fw-semibold fs-6"><?= e($card['onyomi'] ?? '-') ?></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-card p-2.5">
                                <span class="info-label text-muted fw-bold">Kunyomi</span>
                                <span class="info-value text-secondary fw-semibold fs-6"><?= e($card['kunyomi'] ?? '-') ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center text-muted small border-top pt-2">
                    <span>Tekan Spasi untuk kembali ke sisi depan</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Tombol Aksi Tandai Dipelajari -->
    <div class="text-center my-4">
        <form action="<?= url('flashcard/' . $currentCardId . '/complete?index=' . $currentIndexNum . $queryString) ?>" method="POST">
            <?php if(!$isLearned): ?>
                <button type="submit" id="btnComplete" class="btn btn-outline-success rounded-pill px-5 py-3 fw-semibold shadow-sm fs-5 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-check-circle"></i> <span id="learned-btn-text">Tandai Dipelajari</span>
                </button>
            <?php else: ?>
                <button type="submit" id="btnComplete" class="btn btn-success text-white px-5 py-3 rounded-pill fw-semibold shadow-sm fs-5 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i> <span id="learned-btn-text">Telah Dipelajari</span>
                </button>
            <?php endif; ?>
        </form>
    </div>

    <!-- Navigasi Next & Prev -->
    <div id="flashcard-nav-wrapper" class="row align-items-center mt-4">
        <div class="col-4">
            <?php if ($prevIndex !== null): ?>
                <a href="?index=<?= $prevIndex ?><?= $queryString ?>" id="btn-prev-card" class="btn btn-outline-secondary w-100 py-2 rounded-pill fw-semibold">
                    ← Sebelumnya
                </a>
            <?php else: ?>
                <a href="#" class="btn btn-outline-secondary w-100 py-2 rounded-pill fw-semibold disabled opacity-50">
                    ← Sebelumnya
                </a>
            <?php endif; ?>
        </div>

        <div class="col-4 text-center">
            <span class="text-muted small fw-bold">
                <?= $currentDisplay ?> / <?= $totalCards ?? 0 ?>
            </span>
        </div>

        <div class="col-4">
            <?php if ($nextIndex !== null): ?>
                <a href="?index=<?= $nextIndex ?><?= $queryString ?>" id="btn-next-card" class="btn btn-danger w-100 py-2 rounded-pill fw-semibold text-white">
                    Selanjutnya →
                </a>
            <?php else: ?>
                <a href="#" class="btn btn-outline-secondary w-100 py-2 rounded-pill fw-semibold disabled opacity-50">
                    Selesai ✓
                </a>
            <?php endif; ?>
        </div>
    </div>

<?php else: ?>
    <div class="alert alert-warning text-center p-5 rounded-4 shadow-sm">
        <h4>Belum ada data Kanji untuk filter/level ini.</h4>
        <a href="<?= url('flashcard?level=N5&status=all&index=0') ?>" class="btn btn-primary mt-3 rounded-pill px-4">Kembali ke Default (N5)</a>
    </div>
<?php endif; ?>