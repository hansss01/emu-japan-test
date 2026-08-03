<?php
if (empty($categories)):
?>

<div class="text-center py-5 bg-white rounded-4 border">

    <i class="bi bi-chat-square-text fs-1 text-muted"></i>

    <p class="text-muted mt-3 mb-0">
        Belum ada Conversation tersedia.
    </p>

</div>

<?php return; endif; ?>

<div class="categories-wrapper">

<?php foreach ($categories as $category): ?>

<div class="category-card card shadow-sm mb-3 border-0 rounded-4 overflow-hidden">

    <!-- HEADER -->
    <div class="category-header bg-white p-3 p-md-4"
         data-bs-toggle="collapse"
         data-bs-target="#conversation<?= $category['id'] ?>"
         role="button"
         aria-expanded="true">

        <div class="d-flex justify-content-between align-items-center w-100">

            <div class="d-flex align-items-center gap-3">

                <div class="category-icon-box">
                    <i class="<?= e($category['icon']) ?>"></i>
                </div>

                <div>

                    <h5 class="fw-bold mb-1 text-dark fs-6">
                        <?= e($category['title']) ?>
                    </h5>

                    <span class="text-muted small">
                        <?= $category['completed_conversation'] ?>
                        /
                        <?= $category['total_conversation'] ?>
                        Conversation
                    </span>

                </div>

            </div>

            <div class="d-flex align-items-center gap-3">

                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-2 fw-semibold">
                    <?= $category['progress'] ?>%
                </span>

                <div class="toggle-icon-wrapper">
                    <i class="bi bi-chevron-down toggle-icon"></i>
                </div>

            </div>

        </div>

        <div class="progress category-progress mt-3">

            <div class="progress-bar bg-danger"
                 style="width:<?= $category['progress'] ?>%">
            </div>

        </div>

    </div>

    <!-- BODY -->
    <div class="collapse show"
         id="conversation<?= $category['id'] ?>">

        <div class="card-body p-3 p-md-4 border-top bg-light-subtle">

            <div class="d-flex flex-column gap-2">

                <?php foreach ($category['conversations'] as $conversation): ?>

                <a href="<?= url('conversation/' . $conversation['id']) ?>"
                   class="lesson-item d-flex justify-content-between align-items-center p-3 rounded-3 bg-white border text-decoration-none w-100">

                    <div class="d-flex align-items-center gap-3">

                        <div class="status-icon">

                            <?php if ($conversation['is_completed']): ?>

                                <i class="bi bi-check-circle-fill text-success fs-5"></i>

                            <?php else: ?>

                                <i class="bi bi-circle text-secondary fs-5"></i>

                            <?php endif; ?>

                        </div>

                        <div>

                            <div class="fw-semibold text-dark">
                                <?= e($conversation['title']) ?>
                            </div>

                            <div class="small text-muted">
                                <?= e($conversation['description']) ?>
                            </div>

                        </div>

                    </div>

                    <div class="d-flex align-items-center gap-2">

                        <?php if ($conversation['is_completed']): ?>

                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                Selesai
                            </span>

                        <?php else: ?>

                            <span class="badge bg-light text-secondary border rounded-pill">
                                Belum
                            </span>

                        <?php endif; ?>

                        <i class="bi bi-chevron-right text-muted"></i>

                    </div>

                </a>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</div>

<?php endforeach; ?>

</div>