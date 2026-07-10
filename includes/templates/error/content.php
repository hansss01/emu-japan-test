<h1 class="display-4 fw-bold">

    <?= e($errorCode ?? '404'); ?>

</h1>

<h3 class="mb-3">

    <?= e($errorTitle ?? 'Halaman Tidak Ditemukan'); ?>

</h3>

<p class="text-muted">

    <?= e($errorDescription ?? 'Halaman yang Anda cari tidak tersedia atau telah dipindahkan.'); ?>

</p>