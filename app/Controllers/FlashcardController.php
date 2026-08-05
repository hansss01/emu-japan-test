<?php

class FlashcardController extends Controller
{
    private FlashcardModel $flashcardModel;
    private LearningProgressModel $progressModel;

    public function __construct()
    {
        $this->flashcardModel = model('FlashcardModel');
        $this->progressModel  = model('LearningProgressModel');
    }

    /**
     * Ambil ID user login
     */
    private function getUserId(): int
    {
        return (int)(
            $_SESSION['user_id']
            ?? $_SESSION['user']['id']
            ?? 1
        );
    }

    /**
     * Membuat query string agar filter tetap dipertahankan
     */
    private function buildQuery(): string
    {
        return http_build_query([
            'level'   => $_GET['level']   ?? 'ALL',
            'status'  => $_GET['status']  ?? 'all',
            'index'   => $_GET['index']   ?? 0,
            'shuffle' => $_GET['shuffle'] ?? 0,
        ]);
    }

    /**
     * Halaman Flashcard
     */
    public function index()
    {
        $pageTitle = "Flashcard Kanji";

        $userId = $this->getUserId();

        $selectedLevel = $_GET['level'] ?? 'ALL';
        $selectedStatus = $_GET['status'] ?? 'all';
        $currentIndex = isset($_GET['index'])
            ? (int)$_GET['index']
            : 0;

        $isShuffle = isset($_GET['shuffle'])
            && $_GET['shuffle'] == 1;

        /*
        |--------------------------------------------------------------------------
        | Ambil seluruh kartu
        |--------------------------------------------------------------------------
        */

        $cards = $this->flashcardModel->getCards(
            $userId,
            $selectedLevel,
            $selectedStatus,
            $isShuffle
        );

        $totalCards = count($cards);

        if ($currentIndex < 0) {
            $currentIndex = 0;
        }

        if ($currentIndex >= $totalCards && $totalCards > 0) {
            $currentIndex = $totalCards - 1;
        }

        $card = $cards[$currentIndex] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Contoh penggunaan
        |--------------------------------------------------------------------------
        */

        $examples = [];

        if ($card) {
            $examples = $this->flashcardModel->getExamples(
                (int)$card['id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status kartu
        |--------------------------------------------------------------------------
        */

        $isLearned = false;

        if ($card) {
            $isLearned = (int)$card['is_completed'] === 1;
        }

        /*
        |--------------------------------------------------------------------------
        | Progress
        |--------------------------------------------------------------------------
        */

        $stats = $this->flashcardModel->getProgressStats(
            $userId,
            $selectedLevel
        );

        $learnedCount = $stats['learned_count'];
        $totalKanjiOverall = $stats['total_cards'];
        $progressPercent = $stats['progress_percent'];

        /*
        |--------------------------------------------------------------------------
        | Navigasi
        |--------------------------------------------------------------------------
        */

        $currentDisplay = $totalCards > 0
            ? $currentIndex + 1
            : 0;

        $prevIndex = ($currentIndex > 0)
            ? $currentIndex - 1
            : null;

        $nextIndex = ($currentIndex < ($totalCards - 1))
            ? $currentIndex + 1
            : null;

        /*
        |--------------------------------------------------------------------------
        | Render
        |--------------------------------------------------------------------------
        */

        $this->render(
            'flashcard',
            compact(
                'pageTitle',

                'card',
                'cards',
                'examples',

                'currentIndex',
                'currentDisplay',

                'totalCards',

                'prevIndex',
                'nextIndex',

                'selectedLevel',
                'selectedStatus',
                'isShuffle',

                'learnedCount',
                'totalKanjiOverall',
                'progressPercent',

                'isLearned'
            )
        );
    }

    /**
     * Tandai sudah dipelajari
     */
    public function complete(int $id)
    {
        $userId = $this->getUserId();

        $this->progressModel->saveProgress(
            $userId,
            'flashcard',
            $id
        );

        Router::redirect(
            'flashcard?' . $this->buildQuery()
        );
    }

    /**
     * Reset progress
     */
    public function reset()
    {
        $userId = $this->getUserId();

        $level = $_GET['level'] ?? 'ALL';

        if (strtoupper($level) === 'ALL') {

            $this->progressModel
                ->resetAllProgress(
                    $userId,
                    'flashcard'
                );

        } else {

            $this->progressModel
                ->resetProgressByLevel(
                    $userId,
                    'flashcard',
                    $level
                );
        }

        Router::redirect(
            'flashcard?level=' .
            urlencode($level) .
            '&index=0'
        );
    }
}