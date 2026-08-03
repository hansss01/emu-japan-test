<?php
$pageTemplate = 'conversation';
ob_start();
?>

<link rel="stylesheet" href="<?= asset('css/templates/conversation.css') ?>">

<div class="container py-4">

    <!-- HEADER -->
    <div class="materials-hero-progress mb-4 p-4 rounded-4 shadow-sm bg-white border">

        <div class="d-flex justify-content-between align-items-center mb-2 w-100">

            <div>

                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-semibold small mb-2 d-inline-flex align-items-center">
                    <i class="bi bi-chat-dots-fill me-1"></i>
                    Progres Conversation
                </span>

                <h2 class="mb-1 fw-bold text-dark fs-4">
                    <?= e($pageTitle) ?>
                </h2>

                <p class="text-muted mb-0 small">
                    <strong><?= $overall['completed'] ?></strong>
                    dari
                    <strong><?= $overall['total'] ?></strong>
                    Conversation Telah Diselesaikan
                </p>

            </div>

            <div class="text-end">

                <span class="global-percent-display fw-bold text-danger">
                    <?= $overall['progress'] ?>%
                </span>

            </div>

        </div>

        <div class="progress global-progress-bar mt-3">

            <div class="progress-bar bg-danger progress-bar-striped progress-bar-animated"
                role="progressbar"
                style="width:<?= $overall['progress'] ?>%">
            </div>

        </div>

    </div>

    <?php include template('conversation-list.php'); ?>

</div>

<script src="<?= asset('js/conversation.js') ?>"></script>

<?php
$content = ob_get_clean();
include template('base.php');
?>