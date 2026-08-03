<?php

$pageTemplate = 'material-list';

// Menggunakan data progress global dari Controller
$completedMaterials = $overall['completed'] ?? 0;
$totalMaterials = $overall['total'] ?? 0;

// Kalkulasi persentase global
$globalPercentage = $totalMaterials > 0 ? round(($completedMaterials / $totalMaterials) * 100) : 0;

ob_start();
?>

<!-- Import CSS Modul Material -->
<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/templates/material.css') : '/emu-japan/assets/css/templates/material.css' ?>?v=<?= time() ?>">

<div class="container py-4">

    <!-- 1. PROGRESS TOTAL (CLEAN & PROFESSIONAL HEADER) -->
    <div class="materials-hero-progress mb-4 p-4 rounded-4 shadow-sm bg-white border">
        <div class="d-flex justify-content-between align-items-center mb-2 w-100">
            <div>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-semibold small mb-2 d-inline-flex align-items-center">
                    <i class="bi bi-bar-chart-line me-1"></i> Progres Belajar
                </span>
                <h2 class="mb-1 fw-bold text-dark fs-4">Materi Pembelajaran</h2>
                <p class="text-muted mb-0 small">
                    <strong><?= e($completedMaterials) ?></strong> dari <strong><?= e($totalMaterials) ?></strong> Modul Selesai
                </p>
            </div>
            <div class="text-end">
                <span class="global-percent-display fw-bold text-danger"><?= $globalPercentage ?>%</span>
            </div>
        </div>
        
        <!-- Progress Bar Global -->
        <div class="progress global-progress-bar mt-3" style="height: 8px; border-radius: 8px;">
            <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated" 
                 role="progressbar" 
                 style="width: <?= $globalPercentage ?>%;" 
                 aria-valuenow="<?= $globalPercentage ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100">
            </div>
        </div>
    </div>

    <!-- 2. DAFTAR KATEGORI & MATERI -->
    <div class="categories-wrapper">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <div class="category-card card shadow-sm mb-3 border-0 rounded-4 overflow-hidden">

                    <!-- Category Header -->
                    <div class="category-header bg-white p-3 p-md-4"
                         data-bs-toggle="collapse"
                         data-bs-target="#category<?= $category['id'] ?>"
                         role="button"
                         aria-expanded="true"
                         aria-controls="category<?= $category['id'] ?>">
                        
                        <!-- Layout Flexbox Penuh (Space-Between Ujung ke Ujung) -->
                        <div class="d-flex justify-content-between align-items-center w-100">
                            
                            <!-- SISI KIRI: Icon, Judul & Counter -->
                            <div class="d-flex align-items-center gap-3">
                                <div class="category-icon-box">
                                    <i class="<?= e($category['icon'] ?? 'bi bi-folder') ?>"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1 text-dark fs-6"><?= e($category['name']) ?></h5>
                                    <span class="text-muted small">
                                        <?= $category['completed_material'] ?? 0 ?> / <?= $category['total_material'] ?? 0 ?> Selesai
                                    </span>
                                </div>
                            </div>

                            <!-- SISI KANAN: Percentage Badge & Chevron Toggle (Selalu Merapat ke Kanan) -->
                            <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-2 fw-semibold">
                                    <?= $category['progress'] ?? 0 ?>%
                                </span>
                                <div class="toggle-icon-wrapper">
                                    <i class="bi bi-chevron-down toggle-icon text-muted fs-6"></i>
                                </div>
                            </div>

                        </div>

                        <!-- Progress Bar Kategori -->
                        <div class="progress category-progress mt-3" style="height: 5px; border-radius: 5px;">
                            <div class="progress-bar bg-danger"
                                 role="progressbar"
                                 style="width: <?= $category['progress'] ?? 0 ?>%"
                                 aria-valuenow="<?= $category['progress'] ?? 0 ?>"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                            </div>
                        </div>

                    </div>

                    <!-- Collapse Body -->
                    <div class="collapse show" id="category<?= $category['id'] ?>">
                        <div class="card-body p-3 p-md-4 border-top bg-light-subtle">
                            <?php if (!empty($category['materials'])): ?>
                                <!-- Layout Memanjang Penuh -->
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($category['materials'] as $material): ?>
                                        <a href="<?= url('materials/' . $material['slug']) ?>" 
                                           class="lesson-item d-flex justify-content-between align-items-center p-3 rounded-3 bg-white border text-decoration-none w-100">
                                            
                                            <!-- Kiri: Status & Judul -->
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="status-icon">
                                                    <?php if (!empty($material['is_completed'])): ?>
                                                        <i class="bi bi-check-circle-fill text-success fs-6"></i>
                                                    <?php else: ?>
                                                        <i class="bi bi-circle text-black-50 fs-6"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <span class="fw-medium text-dark lesson-title small">
                                                    <?= e($material['title']) ?>
                                                </span>
                                            </div>

                                            <!-- Kanan: Badge Status & Chevron -->
                                            <div class="d-flex align-items-center gap-2 ms-auto">
                                                <?php if (!empty($material['is_completed'])): ?>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 small d-none d-sm-inline-block">
                                                        Selesai
                                                    </span>
                                                <?php endif; ?>
                                                <i class="bi bi-chevron-right fs-6 text-muted arrow-icon"></i>
                                            </div>

                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted text-center py-3 mb-0 small">Belum ada materi di kategori ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5 bg-white rounded-4 border">
                <i class="bi bi-journal-x fs-2 text-muted"></i>
                <p class="text-muted mt-2 mb-0 small">Belum ada kategori materi yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php
$content = ob_get_clean();

include template('base.php');
?>