<?php

ob_start();

include __DIR__ . '/detail/hero.php';

?>

<div class="container py-5">

    <div class="row">

        <div class="col-lg-8">

            <?php include __DIR__ . '/detail/content.php'; ?>

        </div>

        <div class="col-lg-4">

            <?php include __DIR__ . '/detail/sidebar.php'; ?>

        </div>

    </div>

</div>

<?php

include __DIR__ . '/detail/navigation.php';

include __DIR__ . '/detail/related.php';

$content = ob_get_clean();

include template('base.php');