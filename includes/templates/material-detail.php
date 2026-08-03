<?php

$pageTemplate = 'material-detail';

ob_start();

?>

<div class="material-page">

    <div class="container py-4 py-lg-5">

        <div class="row g-4 g-lg-5">

            <!-- =================================================
                 KONTEN MATERI
                 ================================================= -->
            <div class="col-lg-8">

                <main class="material-main">

                    <!-- HEADER -->
                    <div class="material-header mb-4">

                        <span class="badge bg-danger">
                            <?= e($material['level_name'] ?? 'JLPT N5') ?>
                        </span>

                        <h1 class="mt-3 fw-bold">
                            <?= e($material['title']) ?>
                        </h1>

                        <?php if (!empty($material['description'])): ?>

                            <p class="text-muted mb-0">
                                <?= e($material['description']) ?>
                            </p>

                        <?php endif; ?>

                    </div>


                    <!-- CONTENT -->
                    <article class="material-content">

                        <?= $material['content'] ?? '' ?>

                    </article>


                    <!-- COMPLETE -->
                    <div class="material-complete mt-5">

                        <?php if (!$isCompleted): ?>

                            <form
                                action="<?= url(
                                    'materials/' .
                                    $material['slug'] .
                                    '/complete'
                                ) ?>"
                                method="POST">

                                <button
                                    type="submit"
                                    class="btn btn-success">

                                    <i class="bi bi-check-circle me-1"></i>

                                    Tandai Selesai

                                </button>

                            </form>

                        <?php else: ?>

                            <button
                                type="button"
                                class="btn btn-success"
                                disabled>

                                <i class="bi bi-check-circle-fill me-1"></i>

                                Materi Selesai

                            </button>

                        <?php endif; ?>

                    </div>


                    <!-- NAVIGASI -->
                    <div class="material-navigation mt-5">

                        <div class="row g-3">

                            <!-- PREVIOUS -->
                            <div class="col-md-4">

                                <?php if ($previous): ?>

                                    <a
                                        href="<?= url(
                                            'materials/' .
                                            $previous['slug']
                                        ) ?>"
                                        class="btn btn-outline-secondary w-100">

                                        <i class="bi bi-arrow-left me-1"></i>
                                        Sebelumnya

                                    </a>

                                <?php else: ?>

                                    <a
                                        href="<?= url('materials') ?>"
                                        class="btn btn-outline-secondary w-100">

                                        <i class="bi bi-arrow-left me-1"></i>
                                        Daftar Materi

                                    </a>

                                <?php endif; ?>

                            </div>


                            <!-- LIST -->
                            <div class="col-md-4">

                                <a
                                    href="<?= url('materials') ?>"
                                    class="btn btn-outline-secondary w-100">

                                    <i class="bi bi-grid me-1"></i>
                                    Daftar Materi

                                </a>

                            </div>


                            <!-- NEXT -->
                            <div class="col-md-4">

                                <?php if ($next): ?>

                                    <a
                                        href="<?= url(
                                            'materials/' .
                                            $next['slug']
                                        ) ?>"
                                        class="btn btn-danger w-100">

                                        Lanjut

                                        <i class="bi bi-arrow-right ms-1"></i>

                                    </a>

                                <?php else: ?>

                                    <a
                                        href="<?= url('materials') ?>"
                                        class="btn btn-success w-100">

                                        Selesai

                                        <i class="bi bi-check-lg ms-1"></i>

                                    </a>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </main>

            </div>


            <!-- =================================================
                 SIDEBAR MATERI
                 ================================================= -->
            <div class="col-lg-4">

                <aside class="material-sidebar">

                    <div class="material-sidebar-card">

                        <!-- SIDEBAR HEADER -->
                        <div class="material-sidebar-header">

                            <div>
                                <span class="material-sidebar-label">
                                    PEMBELAJARAN
                                </span>

                                <h5 class="mb-0 fw-bold">
                                    Materi Sekitar
                                </h5>
                            </div>

                            <span class="material-sidebar-count">
                                <?= count($sidebarMaterials ?? []) ?>
                            </span>

                        </div>


                        <!-- SIDEBAR LIST -->
                        <div class="material-sidebar-list">

                            <?php if (!empty($sidebarMaterials)): ?>

                                <?php foreach ($sidebarMaterials as $item): ?>

                                    <?php
                                    $isCurrent =
                                        (int)$item['id'] ===
                                        (int)$material['id'];
                                    ?>

                                    <a
                                        href="<?= url(
                                            'materials/' .
                                            $item['slug']
                                        ) ?>"
                                        class="
                                            material-sidebar-item
                                            <?= $isCurrent
                                                ? 'active'
                                                : '' ?>
                                        "
                                    >

                                        <div class="material-sidebar-number">

                                            <?= e(
                                                $item['sort_order'] ??
                                                ''
                                            ) ?>

                                        </div>


                                        <div class="material-sidebar-info">

                                            <div class="material-sidebar-title">

                                                <?= e(
                                                    $item['title']
                                                ) ?>

                                            </div>

                                            <?php if ($isCurrent): ?>

                                                <span class="material-current-label">
                                                    Sedang dipelajari
                                                </span>

                                            <?php endif; ?>

                                        </div>


                                        <i class="
                                            bi bi-chevron-right
                                            material-sidebar-arrow
                                        "></i>

                                    </a>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <div class="text-muted small p-3">
                                    Belum ada materi lainnya.
                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- SIDEBAR FOOTER -->
                        <div class="material-sidebar-footer">

                            <a
                                href="<?= url('materials') ?>"
                                class="text-decoration-none"
                            >

                                <i class="bi bi-grid me-1"></i>

                                Lihat semua materi

                            </a>

                        </div>

                    </div>

                </aside>

            </div>

        </div>

    </div>

</div>


<?php

$content = ob_get_clean();

include template('base.php');

?>