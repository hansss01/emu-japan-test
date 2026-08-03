<?php

class QuizController extends Controller
{
    private QuizModel $quiz;

    public function __construct()
    {
        $this->quiz = model('QuizModel');
    }

    /*
    =====================================================
    USER ID
    =====================================================
    */
    private function getUserId()
    {
        return $_SESSION['user_id']
            ?? $_SESSION['user']['id']
            ?? 1;
    }

    /*
    =====================================================
    LIST QUIZ
    =====================================================
    */
    public function index()
    {
        $userId = $this->getUserId();
        $pageTitle = "Quiz Bahasa Jepang";

        /*
        =====================================================
        FILTER
        =====================================================
        */
        $selectedLevel = !empty($_GET['level']) ? (int) $_GET['level'] : null;
        $selectedProgress = $_GET['progress'] ?? 'all';

        /*
        =====================================================
        DATA
        =====================================================
        */
        $levels = $this->quiz->getLevelsWithCategories(
            $userId,
            $selectedLevel,
            $selectedProgress
        );

        $overall = $this->quiz->getOverallProgress($userId);

        /*
        =====================================================
        VIEW
        =====================================================
        */
        $this->render(
            'quiz',
            compact(
                'pageTitle',
                'levels',
                'overall',
                'selectedLevel',
                'selectedProgress'
            )
        );
    }

    /*
    =====================================================
    DETAIL / PREVIEW QUIZ
    =====================================================
    */
    public function show($slug)
    {
        $userId = $this->getUserId();

        $quiz = $this->quiz->findBySlug($slug);

        if (!$quiz) {
            Router::error404();
            return;
        }

        /*
        ========================================
        Statistik
        ========================================
        */
        $quizStatistic = $this->quiz->getQuizStatistic(
            $quiz['id'],
            $userId
        );

        /*
        ========================================
        Riwayat
        ========================================
        */
        $attemptHistory = $this->quiz->getAttemptHistory(
            $quiz['id'],
            $userId
        );

        /*
        ========================================
        Sidebar
        ========================================
        */
        $sidebarQuiz = $this->quiz->getSidebarQuiz(
            $quiz['level_id'],
            $userId,
            $quiz['id']
        );

        $pageTitle = $quiz['title'];

        $this->render(
            'quiz-preview',
            compact(
                'pageTitle',
                'quiz',
                'quizStatistic',
                'attemptHistory',
                'sidebarQuiz'
            )
        );
    }

    /*
    =====================================================
    START QUIZ
    =====================================================
    */
    public function start($slug) {
        // 1. Pastikan user sudah login (sesuaikan dengan sistem auth kamu)
        if (!isset($_SESSION['user_id'])) {
            redirect('login');
            return;
        }
        $userId = $_SESSION['user_id'];
    
        // 2. Ambil data kuis berdasarkan slug
        $quizModel = new QuizModel();
        $quiz = $quizModel->findBySlug($slug);
    
        if (!$quiz) {
            // Jika kuis tidak ditemukan, lempar ke halaman 404 atau kembali ke index quiz
            redirect('quiz');
            return;
        }
    
        // 3. Ambil daftar pertanyaan untuk kuis ini
        $questions = $quizModel->getQuestions($quiz['id']);
    
        if (empty($questions)) {
            // Jika soal kosong, cegah masuk agar tidak error di view
            $_SESSION['error'] = "Kuis ini belum memiliki soal.";
            redirect('quiz/' . $quiz['slug']);
            return;
        }
    
        // 4. Buat attempt baru di database untuk sesi ujian ini dan dapatkan ID-nya
        $attemptId = $quizModel->createAttempt($userId, $quiz['id']);
    
        // 5. Render tampilan sesi kuis
        // Pastikan file view quiz-session.php yang kita buat sebelumnya berada di folder yang sesuai
        include base_path('includes/templates/quiz-session.php');
    }

    /*
    =====================================================
    SUBMIT QUIZ
    =====================================================
    */
    public function submit($slug)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect("quiz/" . $slug);
            return;
        }

        $userId = $this->getUserId();
        $quiz = $this->quiz->findBySlug($slug);

        if (!$quiz) {
            Router::error404();
            return;
        }

        $attemptId = $_POST['attempt_id'] ?? $_SESSION['active_quiz_attempt']['attempt_id'] ?? null;

        if (!$attemptId) {
            $_SESSION['error'] = "Sesi pengerjaan kuis tidak valid.";
            Router::redirect("quiz/" . $slug);
            return;
        }

        $questions = $this->quiz->getQuestions($quiz['id']);
        $userAnswers = $_POST['answers'] ?? []; // Array [question_id => selected_option]

        $correctCount = 0;
        $wrongCount = 0;
        $totalQuestions = count($questions);

        // Hitung Kunci Jawaban
        foreach ($questions as $q) {
            $qId = $q['id'];
            $selectedAnswer = $userAnswers[$qId] ?? null;

            if ($selectedAnswer !== null && (string)$selectedAnswer === (string)$q['correct_answer']) {
                $correctCount++;
            } else {
                $wrongCount++;
            }
        }

        // Kalkulasi Skor Nilai (0 - 100)
        $score = $totalQuestions > 0 ? (int)round(($correctCount / $totalQuestions) * 100) : 0;

        // Hitung Durasi Pengerjaan
        $startedAt = $_SESSION['active_quiz_attempt']['started_at'] ?? time();
        $durationSeconds = max(1, time() - $startedAt);

        // Update Attempt ke DB
        $this->quiz->finishAttempt(
            (int)$attemptId,
            $score,
            $correctCount,
            $wrongCount,
            $durationSeconds
        );

        // Hapus Session Pengerjaan
        unset($_SESSION['active_quiz_attempt']);

        $_SESSION['success'] = "Kuis berhasil diselesaikan!";
        Router::redirect("quiz/" . $slug);
    }

    /*
    =====================================================
    RESET PROGRESS
    =====================================================
    */
    public function resetProgress()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Router::redirect('quiz');
            return;
        }

        $userId = $this->getUserId();

        $this->quiz->resetProgress($userId);

        $_SESSION['success'] = "Progress quiz berhasil direset.";

        Router::redirect('quiz');
    }
} // <-- Kurung kurawal penutup class Controller berada di bagian paling bawah