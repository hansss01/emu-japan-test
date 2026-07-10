<?php
/**
 * ==========================================================
 * EMU Japan Web
 * Component : Breadcrumb
 * ==========================================================
 */

$items = $items ?? [];
?>

<?php if (!empty($items)) : ?>

<nav class="emu-breadcrumb">

    <ol>

        <?php foreach ($items as $index => $item) : ?>

            <li>

                <?php if (isset($item['url']) && $index != count($items)-1) : ?>

                    <a href="<?= e($item['url']) ?>">

                        <?= e($item['title']) ?>

                    </a>

                <?php else : ?>

                    <span>

                        <?= e($item['title']) ?>

                    </span>

                <?php endif; ?>

            </li>

        <?php endforeach; ?>

    </ol>

</nav>

<?php endif; ?>