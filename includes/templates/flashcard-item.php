<?php
if (!$card):
?>
<div class="alert alert-warning rounded-4 shadow-sm text-center py-5">
    <h4 class="fw-bold mb-2">Flashcard tidak ditemukan</h4>
    <p class="text-muted mb-3">
        Tidak ada data sesuai filter yang dipilih.
    </p>

    <a href="<?= url('flashcard') ?>"
       class="btn btn-danger rounded-pill px-4">
        Kembali
    </a>
</div>

<?php return; endif; ?>

<div class="flashcard-wrapper">

    <div id="flashcard" class="flashcard">

        <!-- ================= FRONT ================= -->

        <div class="flashcard-face flashcard-front">

            <div class="text-center h-100 d-flex flex-column justify-content-center">

                <div class="text-muted small mb-3">
                    Kanji
                </div>

                <h1 class="kanji-display-front">
                    <?= e($card['kanji']) ?>
                </h1>

                <div class="mt-4 text-muted">
                    Klik kartu untuk melihat detail
                </div>

            </div>

        </div>

        <!-- ================= BACK ================= -->

        <div class="flashcard-face flashcard-back">

            <div class="fc-back-body">

                <!-- Header: Kanji (25%) + Arti & Hiragana (75%) -->
                <div class="fc-header-row">
                    <div class="fc-kanji-col">
                        <h1 class="kanji-back-display mb-0">
                            <?= e($card['kanji']) ?>
                        </h1>
                    </div>
                    <div class="fc-info-col">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div>
                                <small class="text-uppercase text-muted d-block" style="font-size: 11px;">
                                    Arti
                                </small>
                                <h3 class="fw-bold mb-0 text-dark">
                                    <?= e($card['meaning']) ?>
                                </h3>
                            </div>
                            <span class="badge bg-danger">
                                <?= e($selectedLevel) ?>
                            </span>
                        </div>
                        <div class="text-danger fw-semibold fs-5 mt-1">
                            <?= e($card['hiragana']) ?>
                        </div>
                    </div>
                </div>

                <!-- Onyomi & Kunyomi (2 Kolom Sejajar) -->
                <div class="row g-2 mb-3 pt-3 border-top">
                    <div class="col-6">
                        <small class="text-muted d-block" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">
                            Onyomi
                        </small>
                        <div class="fw-semibold text-secondary">
                            <?= e($card['onyomi']) ?>
                        </div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block" style="font-size: 11px; font-weight: 700; text-transform: uppercase;">
                            Kunyomi
                        </small>
                        <div class="fw-semibold text-secondary">
                            <?= e($card['kunyomi']) ?>
                        </div>
                    </div>
                </div>

                <!-- Contoh Penggunaan (Gaya Kamus / Dictionary Style) -->
                <?php if (!empty($examples)): ?>

                    <div class="fc-examples-section pt-3 border-top">

                        <h6 class="fw-bold mb-3 text-dark" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                            Contoh Penggunaan
                        </h6>

                        <div class="example-list">
                            <?php foreach ($examples as $index => $example): ?>
                                <div class="example-item py-2 <?= ($index > 0) ? 'border-top' : '' ?>">

                                    <div class="d-flex align-items-baseline gap-2">
                                        <span class="fw-bold fs-5 text-dark" style="font-family: 'Noto Sans JP', sans-serif;">
                                            <?= e($example['example_jp']) ?>
                                        </span>
                                        <span class="text-danger fw-semibold">
                                            <?= e($example['example_hiragana']) ?>
                                        </span>
                                    </div>

                                    <div class="text-secondary fst-italic small">
                                        <?= e($example['example_romaji']) ?>
                                    </div>

                                    <div class="text-dark small mt-1">
                                        <?= e($example['example_id']) ?>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<!-- Tombol Tandai Selesai -->

<div class="text-center my-4">

    <form method="POST"
          action="<?= url('flashcard/'.$card['id'].'/complete?'.http_build_query([
                'level'=>$selectedLevel,
                'status'=>$selectedStatus,
                'index'=>$currentIndex,
                'shuffle'=>$isShuffle?1:0
          ])) ?>">

        <?php if($isLearned): ?>

            <button class="btn btn-success btn-lg rounded-pill px-5 shadow-sm">

                <i class="bi bi-check-circle-fill me-1"></i>

                Telah Dipelajari

            </button>

        <?php else: ?>

            <button class="btn btn-outline-success btn-lg rounded-pill px-5 shadow-sm">

                <i class="bi bi-check-circle me-1"></i>

                Tandai Dipelajari

            </button>

        <?php endif; ?>

    </form>

</div>

<!-- Navigasi -->

<div class="row mt-4 align-items-center">

    <div class="col-4">

        <?php if($prevIndex!==null): ?>

            <a class="btn btn-outline-secondary w-100 rounded-pill py-2"
               href="?<?= http_build_query([
                    'index'=>$prevIndex,
                    'level'=>$selectedLevel,
                    'status'=>$selectedStatus,
                    'shuffle'=>$isShuffle?1:0
               ]) ?>">
                ← Sebelumnya
            </a>

        <?php endif; ?>

    </div>

    <div class="col-4 text-center">

        <span class="fw-bold text-muted">
            <?= $currentDisplay ?> / <?= $totalCards ?>
        </span>

    </div>

    <div class="col-4">

        <?php if($nextIndex!==null): ?>

            <a class="btn btn-danger w-100 rounded-pill py-2 shadow-sm"
               href="?<?= http_build_query([
                    'index'=>$nextIndex,
                    'level'=>$selectedLevel,
                    'status'=>$selectedStatus,
                    'shuffle'=>$isShuffle?1:0
               ]) ?>">
                Selanjutnya →
            </a>

        <?php endif; ?>

    </div>

</div>