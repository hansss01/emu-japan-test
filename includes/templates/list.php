<?php

$pageTemplate = 'list';

// Menghitung total materi dan materi yang sudah diselesaikan untuk progress bar global
$totalMaterials = 0;
$completedMaterials = 0;

foreach ($categories as $category) {
    if (!empty($category['materials'])) {
        $totalMaterials += count($category['materials']);
        foreach ($category['materials'] as $lesson) {
            if (!empty($lesson['is_completed'])) {
                $completedMaterials++;
            }
        }
    }
}

// Menghindari pembagian dengan nol
$globalPercentage = $totalMaterials > 0 ? round(($completedMaterials / $totalMaterials) * 100) : 0;

ob_start();

?>

<div class="container py-4">

    <!-- 1. PROGRESS TOTAL JLPT N5 (GLOBAL PROGRESS) -->
    <div class="materials-header mb-4 p-4 bg-white rounded-4 shadow-sm border">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <h2 class="mb-1" style="font-weight: 700;">📚 Materi Pembelajaran</h2>
                <p class="text-muted m-0">JLPT N5 • <?= count($categories) ?> Kategori</p>
            </div>
            <div class="text-end">
                <span class="fs-4 fw-bold text-success"><?= $globalPercentage ?>%</span>
                <p class="text-muted small m-0"><?= $completedMaterials ?> dari <?= $totalMaterials ?> Selesai</p>
            </div>
        </div>
        <div class="progress" style="height: 10px; border-radius: 10px;">
            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" 
                 role="progressbar" 
                 style="width: <?= $globalPercentage ?>%;" 
                 aria-valuenow="<?= $globalPercentage ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100">
            </div>
        </div>
    </div>

    <!-- 2. DAFTAR KATEGORI & MATERI -->
    <?php foreach ($categories as $category): 
        // Hitung progress per kategori
        $catTotal = !empty($category['materials']) ? count($category['materials']) : 0;
        $catCompleted = 0;
        if ($catTotal > 0) {
            foreach ($category['materials'] as $lesson) {
                if (!empty($lesson['is_completed'])) {
                    $catCompleted++;
                }
            }
        }
        $catPercentage = $catTotal > 0 ? round(($catCompleted / $catTotal) * 100) : 0;
    ?>
        <div class="material-category card shadow-sm mb-4" style="border-radius: 18px; overflow: hidden; border: none;">

            <!-- Category Header -->
            <div class="category-header card-header bg-white border-0 p-4"
                data-bs-toggle="collapse"
                data-bs-target="#category<?= $category['id'] ?>"
                role="button"
                style="cursor: pointer; transition: background-color 0.2s ease;">
                
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div class="flex-grow-1 me-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="mb-0" style="font-weight: 700; color: #9d0b03;"><?= e($category['name']) ?></h4>
                            <span class="badge bg-primary rounded-pill"><?= $catCompleted ?>/<?= $catTotal ?> Materi</span>
                        </div>
                        <!-- Mini Progress Bar Kategori -->
                        <div class="progress" style="height: 6px; border-radius: 10px; background-color: #f0f0f0;">
                            <div class="progress-bar bg-danger" 
                                 role="progressbar" 
                                 style="width: <?= $catPercentage ?>%;" 
                                 aria-valuenow="<?= $catPercentage ?>" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                    <i class="bi bi-chevron-down text-muted"></i>
                </div>
            </div>

            <!-- Collapse Body -->
            <div class="collapse show" id="category<?= $category['id'] ?>">
                <div class="card-body p-0">
                    <div class="lesson-list px-4 pb-3">
                        <?php if (!empty($category['materials'])): ?>
                            <?php foreach ($category['materials'] as $lesson): ?>
                                <a href="<?= url('materials/' . e($lesson['slug'])) ?>" 
                                   class="lesson-item d-flex justify-content-between align-items-center text-decoration-none py-3 border-bottom text-dark"
                                   style="transition: padding-left 0.25s ease, color 0.25s ease;">
                                    <div class="lesson-left d-flex align-items-center gap-3">
                                        <!-- Menampilkan Checklist Hijau jika sudah selesai, lingkaran jika belum -->
                                        <?php if (!empty($lesson['is_completed'])): ?>
                                            <span class="lesson-status text-successfs-5" style="display: inline-flex; align-items: center;">
                                                <i class="bi bi-check-circle-fill text-success"></i>
                                            </span>
                                            <span class="text-decoration-line-through text-muted">
                                                <?= e($lesson['title']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="lesson-status text-muted fs-5" style="display: inline-flex; align-items: center;">
                                                <i class="bi bi-circle"></i>
                                            </span>
                                            <span class="fw-semibold">
                                                <?= e($lesson['title']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <i class="bi bi-chevron-right text-muted"></i>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-4 mb-0">Belum ada materi di kategori ini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    <?php endforeach; ?>

</div>

<?php

$content = ob_get_clean();

include template('base.php');