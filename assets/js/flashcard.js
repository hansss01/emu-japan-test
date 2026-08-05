document.addEventListener("DOMContentLoaded", function() {
    const flashcard = document.getElementById("flashcard");
    if (!flashcard) return;

    // ==========================================
    // 1. STATE MANAGEMENT
    // ==========================================
    const urlParams = new URLSearchParams(window.location.search);

    let state = {
        level: urlParams.get('level') || 'ALL',
        status: urlParams.get('status') || 'all',
        index: parseInt(urlParams.get('index')) || 0,
        shuffle: urlParams.get('shuffle') === '1' ? 1 : 0,
        currentCardId: null,
        totalCards: 0
    };

    // ==========================================
    // 2. DOM ELEMENTS
    // ==========================================
    const el = {
        // Front Side
        kanji: document.getElementById("card-kanji"),
        levelBadge: document.getElementById("card-level-badge"),

        // Back Side
        hiragana: document.getElementById("card-hiragana"),
        meaning: document.getElementById("card-meaning"),
        onyomi: document.getElementById("card-onyomi"),
        kunyomi: document.getElementById("card-kunyomi"),
        exampleList: document.getElementById("card-example-list"),

        // Controls & Stats
        btnPrev: document.getElementById("btn-prev-card"),
        btnNext: document.getElementById("btn-next-card"),
        btnComplete: document.getElementById("btn-complete-card"),
        counterDisplay: document.getElementById("card-counter"),

        // Progress Summary UI
        learnedCount: document.getElementById("stat-learned-count"),
        totalCount: document.getElementById("stat-total-count"),
        progressBar: document.getElementById("stat-progress-bar"),
        progressPercentText: document.getElementById("stat-progress-percent"),

        // Filter Inputs
        levelFilter: document.getElementById("filter-level"),
        statusFilter: document.getElementById("filter-status")
    };

    // ==========================================
    // 3. CORE FETCH & RENDER LOGIC
    // ==========================================

    /**
     * Memuat data kartu spesifik & statistik via AJAX
     */
    async function loadCard() {
        const query = new URLSearchParams({
            level: state.level,
            status: state.status,
            index: state.index,
            shuffle: state.shuffle
        }).toString();

        try {
            const response = await fetch(`flashcard/card?${query}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const result = await response.json();

            if (result.success && result.data) {
                // Selalu pastikan kartu menghadap depan saat memuat kartu baru
                flashcard.classList.remove("flipped");
                renderUI(result.data);
                updateUrlQuery();
            }
        } catch (error) {
            console.error("Gagal memuat data flashcard:", error);
        }
    }

    /**
     * Mengisi data JSON ke elemen HTML DOM
     */
    function renderUI(data) {
        const { card, examples, currentIndex, totalCards, isLearned, stats } = data;

        state.totalCards = totalCards;
        state.index = currentIndex;

        // Jika tidak ada data / kartu kosong
        if (!card) {
            if (el.kanji) el.kanji.textContent = "∅";
            if (el.meaning) el.meaning.textContent = "Tidak ada kartu yang ditemukan.";
            if (el.hiragana) el.hiragana.textContent = "";
            if (el.onyomi) el.onyomi.textContent = "-";
            if (el.kunyomi) el.kunyomi.textContent = "-";
            if (el.exampleList) el.exampleList.innerHTML = `<li class="text-muted text-center py-2">Kosong</li>`;
            state.currentCardId = null;
            updateNavState();
            return;
        }

        state.currentCardId = card.id;

        // Populate Sisi Depan
        if (el.kanji) el.kanji.textContent = card.kanji || card.character || '-';
        if (el.levelBadge) el.levelBadge.textContent = card.level_name || card.level_slug || state.level;

        // Populate Sisi Belakang
        if (el.hiragana) el.hiragana.textContent = card.hiragana || card.reading || '-';
        if (el.meaning) el.meaning.textContent = card.meaning || card.meaning_id || '-';
        if (el.onyomi) el.onyomi.textContent = card.onyomi || '-';
        if (el.kunyomi) el.kunyomi.textContent = card.kunyomi || '-';

        // Populate Contoh Kalimat
        if (el.exampleList) {
            el.exampleList.innerHTML = '';
            if (examples && examples.length > 0) {
                examples.forEach(ex => {
                    const li = document.createElement('li');
                    li.className = 'example-item mb-2';
                    li.innerHTML = `
                        <div class="fw-semibold text-dark">${ex.japanese || ex.example || ''}</div>
                        <small class="text-muted">${ex.meaning || ex.meaning_id || ''}</small>
                    `;
                    el.exampleList.appendChild(li);
                });
            } else {
                el.exampleList.innerHTML = `<li class="text-muted small py-1">Belum ada contoh kalimat.</li>`;
            }
        }

        // Complete Button State
        if (el.btnComplete) {
            if (isLearned) {
                el.btnComplete.classList.add("completed", "btn-success");
                el.btnComplete.classList.remove("btn-outline-success");
                el.btnComplete.title = "Tandai Belum Dipelajari";
            } else {
                el.btnComplete.classList.remove("completed", "btn-success");
                el.btnComplete.classList.add("btn-outline-success");
                el.btnComplete.title = "Tandai Sudah Dipelajari";
            }
        }

        // Update Statistics & Navigation Counter
        if (el.counterDisplay) {
            el.counterDisplay.textContent = totalCards > 0 ? `${currentIndex + 1} / ${totalCards}` : `0 / 0`;
        }

        if (stats) {
            if (el.learnedCount) el.learnedCount.textContent = stats.learned;
            if (el.totalCount) el.totalCount.textContent = stats.total;
            if (el.progressBar) el.progressBar.style.width = `${stats.percent}%`;
            if (el.progressPercentText) el.progressPercentText.textContent = `${stats.percent}%`;
        }

        updateNavState();
    }

    /**
     * Memperbarui state tombol Prev / Next (Disabled/Enabled)
     */
    function updateNavState() {
        if (el.btnPrev) {
            const isFirst = state.index <= 0;
            el.btnPrev.disabled = isFirst;
            el.btnPrev.classList.toggle("disabled", isFirst);
        }

        if (el.btnNext) {
            const isLast = state.index >= state.totalCards - 1 || state.totalCards === 0;
            el.btnNext.disabled = isLast;
            el.btnNext.classList.toggle("disabled", isLast);
        }
    }

    /**
     * Menyinkronkan parameter URL tanpa mereload halaman
     */
    function updateUrlQuery() {
        const query = new URLSearchParams({
            level: state.level,
            status: state.status,
            index: state.index,
            shuffle: state.shuffle
        }).toString();

        const newUrl = `${window.location.pathname}?${query}`;
        window.history.replaceState(null, '', newUrl);
    }

    // ==========================================
    // 4. EVENT LISTENERS & ACTION HANDLERS
    // ==========================================

    // Flip Card Click Handler
    flashcard.addEventListener("click", function(e) {
        if (e.target.closest("button") || e.target.closest("a") || e.target.closest("input") || e.target.closest("form")) {
            return;
        }
        flashcard.classList.toggle("flipped");
    });

    // Navigation Next
    if (el.btnNext) {
        el.btnNext.addEventListener("click", function(e) {
            e.stopPropagation();
            if (state.index < state.totalCards - 1) {
                state.index++;
                loadCard();
            }
        });
    }

    // Navigation Prev
    if (el.btnPrev) {
        el.btnPrev.addEventListener("click", function(e) {
            e.stopPropagation();
            if (state.index > 0) {
                state.index--;
                loadCard();
            }
        });
    }

    // Toggle Complete Status
    if (el.btnComplete) {
        el.btnComplete.addEventListener("click", async function(e) {
            e.stopPropagation();
            if (!state.currentCardId) return;

            try {
                const response = await fetch(`flashcard/complete/${state.currentCardId}`, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const result = await response.json();

                if (result.success) {
                    // Refresh data kartu aktif & statistik tanpa mengubah index
                    loadCard();
                }
            } catch (error) {
                console.error("Gagal memperbarui status complete:", error);
            }
        });
    }

    // Filter Change Listeners (Level / Status)
    if (el.levelFilter) {
        el.levelFilter.addEventListener("change", function() {
            state.level = this.value;
            state.index = 0; // Reset ke kartu pertama jika filter berganti
            loadCard();
        });
    }

    if (el.statusFilter) {
        el.statusFilter.addEventListener("change", function() {
            state.status = this.value;
            state.index = 0;
            loadCard();
        });
    }

    // Shortcut Keyboard
    document.addEventListener("keydown", function(e) {
        if (['INPUT', 'TEXTAREA', 'SELECT', 'BUTTON'].includes(document.activeElement.tagName)) {
            return;
        }

        if (e.code === "Space") {
            e.preventDefault();
            flashcard.classList.toggle("flipped");
        } else if (e.code === "ArrowLeft") {
            if (el.btnPrev && !el.btnPrev.disabled && !el.btnPrev.classList.contains("disabled")) {
                el.btnPrev.click();
            }
        } else if (e.code === "ArrowRight") {
            if (el.btnNext && !el.btnNext.disabled && !el.btnNext.classList.contains("disabled")) {
                el.btnNext.click();
            }
        }
    });

    // Initial Load
    loadCard();
});