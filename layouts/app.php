<?php
require_once __DIR__ . '/../config/functions.php';

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';

if (function_exists('renderBreadcrumb')) { renderBreadcrumb(); } 
?>

<main>
    <?= $content ?>
</main>

<?php
include __DIR__ . '/../includes/footer.php'; 
?>