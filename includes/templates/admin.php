<?php

ob_start();

?>

<div class="admin-layout">

    <?php include __DIR__.'/admin/sidebar.php'; ?>

    <div class="admin-main">

        <?php include __DIR__.'/admin/topbar.php'; ?>

        <?php include __DIR__.'/admin/breadcrumb.php'; ?>

        <?php include __DIR__.'/admin/page-header.php'; ?>

        <?php include __DIR__.'/admin/content.php'; ?>

        <?php include __DIR__.'/admin/footer.php'; ?>

    </div>

</div>

<?php

$content = ob_get_clean();

include template('base.php');