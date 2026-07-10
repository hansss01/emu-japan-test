<?php
/**
 * ==========================================================
 * EMU Japan
 * Global Page Header
 * ==========================================================
 */

$title = $title ?? "EMU Japan";
$subtitle = $subtitle ?? "";
?>

<section class="page-header">

    <div class="container">

        <div class="page-header-content">

            <h1>

                <?= e($title); ?>

            </h1>

            <?php if($subtitle != "") : ?>

                <p>

                    <?= e($subtitle); ?>

                </p>

            <?php endif; ?>

        </div>

    </div>

</section>