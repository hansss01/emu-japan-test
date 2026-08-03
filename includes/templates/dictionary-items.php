<?php if (!empty($words)): ?>
    <?php foreach ($words as $word): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden dictionary-item-card">
                
                <!-- Top Accent Line (Primary Color) -->
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background-color: var(--primary);"></div>
                
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Header Card: Category Badge & JLPT Level -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge badge-soft-primary rounded-pill px-2.5 py-1 small fw-medium">
                                <i class="bi bi-tag-fill me-1"></i><?= e($word['category_name'] ?? 'Umum') ?>
                            </span>
                            <span class="badge bg-dark rounded-pill px-2.5 py-1 small fw-semibold">
                                <?= e($word['level'] ?? 'N5') ?>
                            </span>
                        </div>

                        <!-- Content Area: Susunan Terstruktur di Tengah -->
                        <div class="text-center my-2">
                            
                            <!-- 1. Cara Baca / Romaji (Atas - Tanpa Tanda Kurung) -->
                            <div class="text-muted small font-monospace mb-1">
                                <?= e($word['romaji']) ?>
                            </div>

                            <!-- 2. Huruf Utama Bahasa Jepang (Tengah) -->
                            <h2 class="display-5 fw-bold text-dark mb-1" style="letter-spacing: 1px;">
                                <?= e($word['writing']) ?>
                            </h2>

                            <!-- 3. Kana (Di Bawah Huruf Utama) -->
                            <?php if (!empty($word['reading'])): ?>
                                <div class="text-primary fw-medium fs-5">
                                    <?= e($word['reading']) ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>

                    <!-- 4. Arti Bahasa Indonesia (Paling Bawah) -->
                    <div class="border-top pt-3 mt-3 text-center">
                        <h5 class="fw-semibold text-dark mb-0 fs-6">
                            <?= e($word['meaning']) ?>
                        </h5>
                    </div>

                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <!-- Pesan Data Tidak Ditemukan -->
    <div class="col-12">
        <div class="text-center py-5 bg-white rounded-4 shadow-sm border-0">
            <i class="bi bi-search fs-1 text-muted mb-3 d-block" style="opacity: 0.4;"></i>
            <h5 class="fw-semibold text-dark mb-1">Kosakata Tidak Ditemukan</h5>
            <p class="text-muted mb-0 small">Kosakata yang kamu cari tidak ditemukan atau data belum tersedia untuk filter ini.</p>
        </div>
    </div>
<?php endif; ?>