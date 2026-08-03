<?php
// Mencegah user kembali ke halaman ini setelah submit menggunakan tombol "Back" pada browser
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$pageTemplate = 'quiz-session';
ob_start();
?>

<!-- Tambahkan sedikit custom CSS untuk tampilan radio button jawaban yang menarik -->
<style>
.option-label {
    display: block;
    padding: 1rem;
    margin-bottom: 0.5rem;
    border: 2px solid #e9ecef;
    border-radius: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    background-color: #fff;
}
.option-label:hover {
    border-color: #adb5bd;
    background-color: #f8f9fa;
}
.option-input:checked + .option-label {
    border-color: #9d0b03;
    background-color: #fff5f5;
    font-weight: 600;
}
.option-input {
    display: none; /* Sembunyikan radio default */
}
.question-card {
    scroll-margin-top: 100px; /* Jarak atas saat di-scroll otomatis */
}
#timer-badge {
    font-variant-numeric: tabular-nums; /* Agar angka timer tidak bergeser */
}
</style>

<!-- Navbar / Header Kuis Sticky -->
<div class="sticky-top bg-white border-bottom shadow-sm py-3" style="z-index: 1020;">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-dark text-truncate" style="max-width: 60vw;">
                <?= e($quiz['title']) ?>
            </h5>
            <small class="text-muted">Soal: <span id="answered-count">0</span> / <?= count($questions) ?></small>
        </div>
        <div>
            <!-- Timer Berjalan -->
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2 fs-6" id="timer-badge">
                <i class="bi bi-clock me-1"></i> <span id="timer-display">00:00</span>
            </span>
        </div>
    </div>
</div>

<div class="container py-4">
   <!-- Bagian tag form di quiz-session.php -->
<form action="<?= url("quiz/{$quiz['slug']}/submit") ?>" method="POST" id="quizForm">
        
        <!-- Hidden input untuk ID Percobaan yang digenerate oleh Controller -->
        <input type="hidden" name="attempt_id" value="<?= $attemptId ?>">

        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <?php foreach ($questions as $index => $q): 
                    $nomor = $index + 1;
                ?>
                    <!-- Kartu Soal -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4 question-card" id="q-<?= $nomor ?>">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                            <h6 class="text-danger fw-bold mb-0">Pertanyaan <?= $nomor ?> dari <?= count($questions) ?></h6>
                        </div>
                        <div class="card-body p-4">
                            
                            <!-- Teks Pertanyaan -->
                            <h5 class="text-dark mb-4 lh-base" style="font-size: 1.15rem;">
                                <?= nl2br(e($q['question_text'])) ?>
                            </h5>

                            <!-- Opsi Jawaban (A, B, C, D) -->
                            <div class="options-container">
                                <?php 
                                // Asumsi kolom di database: option_a, option_b, option_c, option_d
                                $options = [
                                    'A' => $q['option_a'],
                                    'B' => $q['option_b'],
                                    'C' => $q['option_c'],
                                    'D' => $q['option_d']
                                ];
                                
                                foreach ($options as $key => $val): 
                                    if (empty(trim($val))) continue; // Lewati jika opsi kosong
                                ?>
                                    <input type="radio" 
                                           class="option-input answer-radio" 
                                           name="answers[<?= $q['id'] ?>]" 
                                           id="q<?= $q['id'] ?>_<?= $key ?>" 
                                           value="<?= $key ?>" 
                                           required>
                                    <label class="option-label d-flex align-items-center gap-3" for="q<?= $q['id'] ?>_<?= $key ?>">
                                        <span class="badge bg-light text-dark border p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                            <?= $key ?>
                                        </span>
                                        <span><?= e($val) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Tombol Submit -->
                <div class="text-center mt-5 mb-4">
                    <button type="submit" class="btn btn-danger btn-lg px-5 py-3 rounded-pill fw-bold shadow-sm" id="btnSubmit">
                        <i class="bi bi-check2-circle me-2"></i> Selesai & Kirim Jawaban
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>

<!-- Script untuk Timer dan Penghitung Jawaban -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Logika Waktu (Stopwatch berjalan dari 0)
    let secondsElapsed = 0;
    const timerDisplay = document.getElementById('timer-display');

    setInterval(function() {
        secondsElapsed++;
        let m = Math.floor(secondsElapsed / 60);
        let s = secondsElapsed % 60;
        timerDisplay.textContent = (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
    }, 1000);

    // 2. Menghitung Berapa Soal yang Sudah Dijawab
    const radios = document.querySelectorAll('.answer-radio');
    const answeredCountDisplay = document.getElementById('answered-count');
    const totalQuestions = <?= count($questions) ?>;
    
    // Set untuk menyimpan ID pertanyaan yang sudah dijawab
    const answeredQuestions = new Set();

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            // Ambil ID pertanyaan dari nama input (contoh: answers[5] -> ambil 5)
            const match = this.name.match(/\[(\d+)\]/);
            if (match) {
                answeredQuestions.add(match[1]);
                answeredCountDisplay.textContent = answeredQuestions.size;
                
                // Ubah warna text info jika semua terjawab
                if (answeredQuestions.size === totalQuestions) {
                    answeredCountDisplay.parentElement.classList.remove('text-muted');
                    answeredCountDisplay.parentElement.classList.add('text-success', 'fw-bold');
                }
            }
        });
    });

    // 3. Konfirmasi sebelum Submit
    document.getElementById('quizForm').addEventListener('submit', function(e) {
        if (answeredQuestions.size < totalQuestions) {
            e.preventDefault();
            alert("Masih ada " + (totalQuestions - answeredQuestions.size) + " soal yang belum dijawab. Mohon lengkapi semua jawaban.");
            
            // Auto scroll ke soal pertama yang kosong
            const firstEmpty = document.querySelector('.options-container:not(:has(:checked))');
            if (firstEmpty) {
                firstEmpty.closest('.question-card').scrollIntoView({ behavior: 'smooth' });
            }
        } else {
            const confirmSubmit = confirm("Apakah kamu yakin ingin menyelesaikan kuis ini?");
            if (!confirmSubmit) {
                e.preventDefault();
            } else {
                document.getElementById('btnSubmit').innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Mengirim...';
                document.getElementById('btnSubmit').disabled = true;
            }
        }
    });
});
</script>

<?php
$content = ob_get_clean();
// Menggunakan template base kosong agar tidak ada navigasi utama yang mengganggu saat ujian (Optional)
// Tapi jika ingin tetap ada footer/header biasa, gunakan:
include template('base.php');