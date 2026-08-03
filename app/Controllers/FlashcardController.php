<?php

class FlashcardController extends Controller
{
    private $kanjiModel;
    private $progressModel;

    public function __construct()
    {
        $this->kanjiModel = model('KanjiModel');
        $this->progressModel = new LearningProgressModel();
    }

    private function getUserId()
    {
        return $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 1;
    }

    public function index()
    {
        $pageTitle      = "Flashcard Kanji";
        $userId         = $this->getUserId();
        $selectedLevel  = isset($_GET['level']) ? trim($_GET['level']) : 'N5';
        $selectedStatus = isset($_GET['status']) ? trim($_GET['status']) : 'all'; // 'all', 'unlearned', 'learned'
        $currentIndex   = isset($_GET['index']) ? (int)$_GET['index'] : 0;
        $isShuffle      = isset($_GET['shuffle']) && $_GET['shuffle'] === '1';

        // 1. Susun Query SQL Berdasarkan Level dan Filter Status (Normalized UPPER)
        if (strtoupper($selectedLevel) === 'ALL') {
            $sql = "SELECT k.*, COALESCE(ulp.is_completed, 0) as is_completed 
                    FROM kanji k 
                    LEFT JOIN user_learning_progress ulp ON k.id = ulp.item_id AND ulp.user_id = ? AND ulp.module = 'flashcard'";
            $params = [$userId];
            $types = "i";
        } else {
            $sql = "SELECT k.*, COALESCE(ulp.is_completed, 0) as is_completed 
                    FROM kanji k 
                    LEFT JOIN user_learning_progress ulp ON k.id = ulp.item_id AND ulp.user_id = ? AND ulp.module = 'flashcard'
                    WHERE UPPER(k.jlpt_level) = UPPER(?)";
            $params = [$userId, $selectedLevel];
            $types = "is";
        }

        // Filter Status (Semua / Belum / Sudah Dipelajari)
        if ($selectedStatus === 'unlearned') {
            $sql .= (strtoupper($selectedLevel) === 'ALL' ? " WHERE" : " AND") . " (ulp.is_completed IS NULL OR ulp.is_completed = 0)";
        } elseif ($selectedStatus === 'learned') {
            $sql .= (strtoupper($selectedLevel) === 'ALL' ? " WHERE" : " AND") . " ulp.is_completed = 1";
        }

        // Urutan (Shuffle / Default ID)
        if ($isShuffle) {
            $sql .= " ORDER BY RAND()";
        } else {
            $sql .= " ORDER BY k.id ASC";
        }

        // Eksekusi Query menggunakan koneksi database yang aman dari model
        $cards = [];
        $dbConn = method_exists($this->kanjiModel, 'getDbConnection') 
            ? $this->kanjiModel->getDbConnection() 
            : (property_exists($this->kanjiModel, 'db') ? $this->kanjiModel->db : null);

        if ($dbConn) {
            $stmt = $dbConn->prepare($sql);
            if ($stmt) {
                if (!empty($params)) {
                    $stmt->bind_param($types, ...$params);
                }
                $stmt->execute();
                $cards = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            }
        }
        
        $cards = $cards ?? [];
        $totalCards = count($cards);

        // 2. Validasi Index & Card Aktif
        if ($currentIndex < 0) $currentIndex = 0;
        if ($currentIndex >= $totalCards && $totalCards > 0) $currentIndex = $totalCards - 1;

        $card = !empty($cards) ? $cards[$currentIndex] : null;
        $examples = [];
        $isLearned = false;
        $currentDisplay = $totalCards > 0 ? ($currentIndex + 1) : 0;

        if ($card && isset($card['id'])) {
            $examples = $this->kanjiModel->getExamples($card['id']);
            $isLearned = (int)($card['is_completed'] ?? 0) === 1;
        }

        // 3. Hitung Navigasi Next/Prev
        $prevIndex = ($currentIndex > 0) ? $currentIndex - 1 : null;
        $nextIndex = ($currentIndex < $totalCards - 1) ? $currentIndex + 1 : null;

        // 4. STATISTIK PROGRESS KESELURUHAN LEVEL
        if (strtoupper($selectedLevel) === 'ALL') {
            $learnedCount      = $this->progressModel->getLearnedCountAll($userId);
            $totalKanjiOverall = $this->kanjiModel->getTotalCount();
        } else {
            $learnedCount      = $this->progressModel->getLearnedCountByLevel($userId, $selectedLevel);
            $totalKanjiOverall = $this->kanjiModel->getCountByLevel($selectedLevel);
        }

        $progressPercent = ($totalKanjiOverall > 0) ? round(($learnedCount / max($totalKanjiOverall, 1)) * 100) : 0;
        $resetUrl = url('flashcard/reset-progress?level=' . urlencode($selectedLevel));

        // Render view template flashcard utama (totalKanjiOverall SUDAH DITAMBAHKAN)
        $this->render('flashcard', compact(
            'pageTitle', 
            'card', 
            'examples', 
            'currentIndex', 
            'currentDisplay',
            'totalCards', 
            'totalKanjiOverall',
            'prevIndex', 
            'nextIndex',
            'selectedLevel',
            'selectedStatus',
            'isShuffle',
            'learnedCount',
            'progressPercent',
            'isLearned',
            'resetUrl'
        ));
    }

    /**
     * Endpoint untuk menandai kartu selesai (Form Submit Handler)
     */
    public function complete($cardId)
    {
        $userId = $this->getUserId();
        $cardId = (int)$cardId;

        if ($cardId > 0) {
            $this->progressModel->complete($userId, 'flashcard', $cardId);
        }

        // Ambil parameter dari query string saat form disubmit
        $level   = $_GET['level'] ?? 'N5';
        $status  = $_GET['status'] ?? 'all';
        $index   = $_GET['index'] ?? 0;
        $shuffle = $_GET['shuffle'] ?? '0';

        // Redirect kembali ke halaman flashcard dengan state query yang lengkap
        Router::redirect('flashcard?level=' . urlencode($level) . '&status=' . urlencode($status) . '&index=' . (int)$index . '&shuffle=' . urlencode($shuffle));
    }

    /**
     * Endpoint untuk mereset progress flashcard berdasarkan level
     */
    public function reset()
    {
        $userId = $this->getUserId();
        $selectedLevel = $_GET['level'] ?? 'N5';

        if (strtoupper($selectedLevel) === 'ALL') {
            if (method_exists($this->progressModel, 'resetAllProgress')) {
                $this->progressModel->resetAllProgress($userId, 'flashcard');
            }
        } else {
            $this->progressModel->resetProgressByLevel($userId, $selectedLevel);
        }

        Router::redirect('flashcard?level=' . urlencode($selectedLevel) . '&index=0');
    }
}