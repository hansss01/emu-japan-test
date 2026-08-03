<?php
$pageTemplate = "dictionary";
ob_start();
?>

<!-- Import CSS Modul Dictionary -->
<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/templates/dictionary.css') : '/emu-japan/assets/css/templates/dictionary.css' ?>?v=<?= time() ?>">

<div class="container py-4">

    <!-- 1. Header Section -->
    <div class="d-flex align-items-center mb-4 gap-3">
        <div>
            <h2 class="mb-1 fw-bold text-dark">Kamus Kosakata</h2>
            <p class="text-muted mb-0 small">Temukan dan pelajari kosakata Bahasa Jepang berdasarkan jenjang JLPT.</p>
        </div>
    </div>

    <!-- 2. Panel Kosakata Acak (Collapse & Clean Layout) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden dictionary-card">
        <div class="card-header bg-white border-0 p-3 p-md-4 d-flex justify-content-between align-items-center" 
             data-bs-toggle="collapse" 
             data-bs-target="#randomWordPanel" 
             role="button" 
             aria-expanded="true" 
             aria-controls="randomWordPanel">
            <div class="d-flex align-items-center gap-3">
                <div class="category-icon-box">
                    <i class="bi bi-shuffle"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-semibold text-dark">Kosakata Acak Hari Ini</h6>
                    <span class="text-muted small">Latih ingatan kosakata kamu secara acak</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-sm-inline-block">Tampilkan / Sembunyikan</span>
                <div class="toggle-icon-wrapper">
                    <i class="bi bi-chevron-down toggle-icon text-muted fs-6"></i>
                </div>
            </div>
        </div>
        
        <!-- Isi Kosakata Acak -->
        <div class="collapse show border-top" id="randomWordPanel">
            <div class="card-body p-4 p-md-5 bg-light-subtle text-center">
                <div class="d-flex flex-column align-items-center justify-content-center">
                    
                    <!-- 1. Cara Baca / Romaji (Atas) -->
                    <span class="text-muted font-monospace mb-2" style="letter-spacing: 1px;">
                        <?= e($randomWord['romaji']) ?>
                    </span>

                    <!-- 2. Huruf Asli Bahasa Jepang (Tengah - Fokus Utama) -->
                    <h1 class="display-3 fw-bold text-dark mb-2" style="letter-spacing: 2px;">
                        <?= e($randomWord['writing']) ?>
                    </h1>

                    <!-- 3. Kana (Di bawah Huruf Utama) -->
                    <?php if(!empty($randomWord['reading'])): ?>
                        <h4 class="text-primary mb-3 fw-medium">
                            <?= e($randomWord['reading']) ?>
                        </h4>
                    <?php endif; ?>

                    <hr class="w-25 mx-auto my-3 opacity-10">

                    <!-- 4. Arti Bahasa Indonesia -->
                    <h4 class="fw-bold text-dark mb-4 fs-5">
                        <?= e($randomWord['meaning']) ?>
                    </h4>
                    
                    <!-- Tombol Refresh Selaras Palet Tema -->
                    <a href="<?= url('dictionary') ?>" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm">
                        <i class="bi bi-arrow-clockwise me-1"></i> Acak Ulang
                    </a>

                </div>
            </div>
        </div>
    </div>

    <!-- 3. Form Filter Kosakata (Real-time & Stylized) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 filter-card">
        <div class="card-body p-3 p-md-4">
            
            <div class="d-flex align-items-center gap-2 mb-3 text-muted">
                <i class="bi bi-funnel fs-6"></i>
                <span class="fw-semibold text-uppercase small" style="letter-spacing: 0.5px;">Filter Kosakata</span>
            </div>

            <form id="filterForm" method="GET" action="<?= url('dictionary') ?>">
                <div class="row g-3">
                    
                    <!-- Search Input -->
                    <div class="col-lg-5">
                        <div class="input-group search-input-group h-100">
                            <span class="input-group-text bg-light border-0 text-muted px-3">
                                <i class="bi bi-search"></i>
                            </span>
                            <input id="searchInput" type="text" class="form-control bg-light border-0 ps-0 fs-6" name="search" placeholder="Cari kosakata, cara baca, atau arti..." value="<?= e($keyword ?? '') ?>" autocomplete="off">
                        </div>
                    </div>

                    <!-- Filter Level JLPT -->
                    <div class="col-lg-2">
                        <select id="levelSelect" class="form-select bg-light border-0 fs-6 filter-select h-100" name="level">
                            <option value="N5" <?= ($level??"")=="N5"?"selected":"" ?>>JLPT N5</option>
                            <option value="N4" <?= ($level??"")=="N4"?"selected":"" ?>>JLPT N4</option>
                            <option value="N3" <?= ($level??"")=="N3"?"selected":"" ?>>JLPT N3</option>
                            <option value="N2" <?= ($level??"")=="N2"?"selected":"" ?>>JLPT N2</option>
                            <option value="N1" <?= ($level??"")=="N1"?"selected":"" ?>>JLPT N1</option>
                        </select>
                    </div>

                    <!-- Filter Kategori -->
                    <div class="col-lg-3">
                        <select id="categorySelect" class="form-select bg-light border-0 fs-6 filter-select h-100" name="category">
                            <option value="">Semua Kategori</option>
                            <?php if(!empty($categories)): ?>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['id']?>" <?= ($category??"")==$cat['id']?"selected":"" ?>>
                                        <?= e($cat['name'])?>
                                    </option>
                                <?php endforeach;?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Filter Sortir (A-Z) -->
                    <div class="col-lg-2">
                        <select id="sortSelect" class="form-select bg-light border-0 fs-6 filter-select h-100" name="sort">
                            <option value="ASC" <?= ($sort??"")=="ASC"?"selected":"" ?>>A - Z</option>
                            <option value="DESC" <?= ($sort??"")=="DESC"?"selected":"" ?>>Z - A</option>
                        </select>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- 4. Area Render Real-Time Dictionary Items -->
    <div class="row g-3 g-md-4" id="dictionary-list">
        <?php include template('dictionary-items.php'); ?>
    </div>

</div>

<!-- SCRIPT REAL-TIME SEARCH -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const levelSelect = document.getElementById('levelSelect');
    const categorySelect = document.getElementById('categorySelect');
    const sortSelect = document.getElementById('sortSelect');
    const dictionaryList = document.getElementById('dictionary-list');

    let debounceTimer;

    function fetchResults() {
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData).toString();
        
        dictionaryList.style.opacity = '0.4';
        dictionaryList.style.transition = 'opacity 0.2s ease';

        fetch(`${filterForm.action}?${params}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            dictionaryList.innerHTML = html;
            dictionaryList.style.opacity = '1';
        })
        .catch(error => {
            console.error('Error:', error);
            dictionaryList.style.opacity = '1';
        });
    }

    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        fetchResults();
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        const query = this.value.trim();

        if (query.length > 0 && query.length < 2) {
            return; 
        }

        debounceTimer = setTimeout(fetchResults, 400); 
    });

    levelSelect.addEventListener('change', fetchResults);
    categorySelect.addEventListener('change', fetchResults);
    sortSelect.addEventListener('change', fetchResults);
});
</script>

<?php
$content = ob_get_clean();
include template('base.php');
?>