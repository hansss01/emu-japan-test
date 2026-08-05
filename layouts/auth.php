<?php
require_once __DIR__ . '/../config/functions.php';

// Pastikan variabel $pageTemplate tersetting agar css/templates/auth.css termuat di head
if (!isset($pageTemplate)) {
    $pageTemplate = 'auth';
}

include __DIR__ . '/../includes/head.php';
?>

<body class="auth-page">

    <main class="auth-container">
        <?= $content ?? '' ?>
    </main>

    <script src="<?= asset('js/auth.js') ?>"></script>

</body>
</html>