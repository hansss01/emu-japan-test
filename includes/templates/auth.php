<?php

ob_start();

?>

<div class="auth-wrapper">

    <div class="container">

        <div class="row justify-content-center align-items-center min-vh-100">

            <div class="col-lg-10">

                <div class="row auth-card shadow">

                    <!-- Banner -->

                    <div class="col-lg-6 d-none d-lg-flex">

                        <?php include __DIR__.'/auth/side-banner.php'; ?>

                    </div>

                    <!-- Form -->

                    <div class="col-lg-6">

                        <?php include __DIR__.'/auth/header.php'; ?>

                        <?php include __DIR__.'/auth/form.php'; ?>

                        <?php include __DIR__.'/auth/social-login.php'; ?>

                        <?php include __DIR__.'/auth/footer.php'; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php

$content = ob_get_clean();

include template('base.php');