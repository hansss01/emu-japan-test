<section class="page-header">

    <div class="container">

        <h1><?= e($pageHeading ?? $pageTitle); ?></h1>

        <?php if (!empty($pageDescription)): ?>

            <p>

                <?= e($pageDescription); ?>

            </p>

        <?php endif; ?>

    </div>

</section>