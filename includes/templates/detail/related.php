<section class="py-5">

    <div class="container">

        <h3 class="mb-4">

            Materi Terkait

        </h3>

        <div class="row g-4">

            <?php

            for ($i = 1; $i <= 3; $i++) :

            ?>

                <div class="col-md-4">

                    <?php include component('cards/lesson-card.php'); ?>

                </div>

            <?php endfor; ?>

        </div>

    </div>

</section>