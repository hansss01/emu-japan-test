<?php
ob_start();
?>

<!-- Perbaikan Path CSS: Menggunakan helper asset() atau base_url() framework -->
<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/templates/character.css') : '/emu-japan/assets/css/templates/character.css' ?>?v=<?= time() ?>">

<div class="container py-4">

    <!-- Header Halaman -->
    <div class="mb-4 text-center text-md-start">
        <h2 class="fw-bold mb-1 text-dark">
            <?= e($pageTitle ?? 'Tabel Karakter Kana') ?>
        </h2>
        <p class="text-muted mb-0">Klik pada salah satu karakter untuk melihat detail cara baca dan contoh kata.</p>
    </div>

    <!-- TABEL UTAMA KARAKTER -->
    <div class="character-table-container mb-5">
        <?php foreach ($groups as $groupName => $characters): ?>
            <div class="character-group-row mb-4">
                
                <!-- Grid Responsif: Mobile 3 kolom (col-4), Tablet 4 kolom (col-sm-3), Desktop 6 kolom (col-lg-2) -->
                <div class="row g-2 g-md-3 align-items-stretch">
                    
                    <!-- BOX BARIS (HEADER) - BENTUK BOX SAMA, WARNA MERAH, FONT PUTIH, MATI / TIDAK BISA DIKLIK -->
                    <div class="col-4 col-sm-3 col-md-3 col-lg-2">
                        <div class="character-card-header">
                            <div class="header-label">HURUF</div>
                            <div class="header-title"><?= e($groupName) ?></div>
                        </div>
                    </div>

                    <!-- BOX HURUF-HURUF (BISA DIKLIK) -->
                    <?php foreach ($characters as $char): ?>
                        <div class="col-4 col-sm-3 col-md-3 col-lg-2">
                            <div class="character-card js-char-card"
                                 data-character="<?= e($char['character'] ?? '') ?>"
                                 data-romaji="<?= e($char['romaji'] ?? '') ?>"
                                 data-example="<?= e($char['example'] ?? '') ?>"
                                 data-meaning="<?= e($char['meaning'] ?? '') ?>"
                                 data-group="<?= e($groupName) ?>"
                            >
                                <div class="character-jp">
                                    <?= e($char['character'] ?? '—') ?>
                                </div>
                                <div class="character-romaji">
                                    <?= e($char['romaji'] ?? '') ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<!-- MODAL DETAIL HURUF -->
<div class="modal fade" id="characterModal" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" tabindex="-1">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            
            <div class="modal-header border-0 bg-light pb-0">
                <span class="badge bg-danger rounded-pill px-3 py-2 fw-bold" id="modalGroupBadge">
                    Baris A
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body text-center pt-2 pb-4 px-4">
                
                <!-- Display Karakter & Romaji -->
                <div class="char-display-box my-3 py-3 rounded-4">
                    <h1 id="modalCharacter" class="char-main-text">あ</h1>
                    <div id="modalRomaji" class="char-romaji-text">a</div>
                </div>

                <!-- Contoh Kosakata -->
                <div class="example-section text-start mt-4">
                    <h6 class="fw-bold text-secondary text-uppercase small mb-2 ms-1">
                        Contoh Kata
                    </h6>
                    <div class="example-card p-3 rounded-3 border bg-white shadow-sm">
                        <div id="modalExample" class="fw-bold fs-4 text-dark mb-1">
                            朝 (あさ)
                        </div>
                        <div id="modalMeaning" class="text-muted">
                            Pagi / Morning
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const charCards = document.querySelectorAll('.js-char-card');
    const modalEl = document.getElementById('characterModal');
    
    if (charCards.length > 0 && modalEl) {
        let bsModal = bootstrap.Modal.getInstance(modalEl);
        if (!bsModal) {
            bsModal = new bootstrap.Modal(modalEl, {
                backdrop: true,
                keyboard: true
            });
        }

        charCards.forEach(card => {
            card.addEventListener('click', function () {
                const char = this.getAttribute('data-character') || '—';
                const romaji = this.getAttribute('data-romaji') || '';
                const example = this.getAttribute('data-example') || '—';
                const meaning = this.getAttribute('data-meaning') || '—';
                let group = this.getAttribute('data-group') || 'Kana';

                // Mencegah duplikasi kata "Baris" jika variabel group sudah mengandung kata "Baris"
                const formattedGroup = group.toLowerCase().startsWith('baris') ? group : 'Baris ' + group;

                document.getElementById('modalCharacter').innerText = char;
                document.getElementById('modalRomaji').innerText = romaji;
                document.getElementById('modalExample').innerText = example;
                document.getElementById('modalMeaning').innerText = meaning;
                document.getElementById('modalGroupBadge').innerText = formattedGroup;

                bsModal.show();
            });
        });

        modalEl.addEventListener('hide.bs.modal', function () {
            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(backdrop => backdrop.remove());
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('padding-right');
            document.body.style.removeProperty('overflow');
        });
    }
});
</script>

<?php
$content = ob_get_clean();

include template('base.php');
?>