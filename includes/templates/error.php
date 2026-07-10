<?php

ob_start();

include __DIR__ . '/error/hero.php';

?>

<div class="container py-5">

    <div class="row align-items-center">

        <div class="col-lg-6">

            <?php include __DIR__.'/error/content.php'; ?>

            <?php include __DIR__.'/error/actions.php'; ?>

        </div>

        <div class="col-lg-6 text-center">

            <?php include __DIR__.'/error/illustration.php'; ?>

        </div>

    </div>

</div>

<?php

$content = ob_get_clean();

include template('base.php');