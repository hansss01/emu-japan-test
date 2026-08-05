<?php

class QuizModel extends Model
{
    /*
    =====================================================
    CREATE ATTEMPT
    =====================================================
    */
    public function createAttempt(int $userId, int $quizId)
    {
        $stmt = $this->db->prepare("
            INSERT INTO quiz_attempts
            (
                user_id,
                quiz_id,
                status,
                score,
                total_questions,
                correct_answers,
                wrong_answers,
                duration_seconds,
                started_at,
                created_at
            )
            VALUES
            (
                ?,
                ?,
                'in_progress',
                0,
                0,
                0,
                0,
                0,
                NOW(),
                NOW()
            )
        ");

        $stmt->bind_param("ii", $userId, $quizId);
        $stmt->execute();

        return $this->db->insert_id;
    }

    public function finishAttempt(
        int $attemptId,
        float $score,
        int $totalQuestions,
        int $correctCount,
        int $wrongCount,
        int $durationSeconds
    ) {
        $stmt = $this->db->prepare("
            UPDATE quiz_attempts
            SET
                status = 'completed',
                score = ?,
                total_questions = ?,
                correct_answers = ?,
                wrong_answers = ?,
                duration_seconds = ?,
                finished_at = NOW(),
                updated_at = NOW()
            WHERE id = ?
        ");
    
        if (!$stmt) {
            die("Prepare failed: " . $this->db->error);
        }

        $stmt->bind_param(
            "diiiii",
            $score,
            $totalQuestions,
            $correctCount,
            $wrongCount,
            $durationSeconds,
            $attemptId
        );
    
        $execute = $stmt->execute();
        
        if (!$execute) {
            die("Execute failed: " . $stmt->error);
        }

        return $execute;
    }

    /*
    =====================================================
    LEVEL + CATEGORY + QUIZ
    =====================================================
    */
    public function getLevelsWithCategories(
        int $userId,
        ?int $selectedLevel = null,
        string $selectedProgress = 'all'
    ) {
        $stmt = $this->db->prepare("
            SELECT *
            FROM levels
            WHERE status = 1
            ORDER BY sort_order ASC
        ");
        $stmt->execute();
        $result = $stmt->get_result();

        $allLevels = [];
        while ($level = $result->fetch_assoc()) {
            $level['categories'] = $this->getCategories(
                (int)$level['id'],
                $userId,
                $selectedProgress
            );

            $allLevels[] = $level;
        }

        return $allLevels;
    }

    /*
    =====================================================
    OVERALL PROGRESS (Struktur Baru)
    =====================================================
    */
    public function getOverallProgress(int $userId)
    {
        // 1. Total seluruh kuis aktif di sistem
        $rowTotal = $this->db
            ->query("
                SELECT COUNT(*) AS total 
                FROM quizzes 
                WHERE status = 1
            ")
            ->fetch_assoc();
        
        $totalQuiz = (int)($rowTotal['total'] ?? 0);
        $maxScore  = $totalQuiz * 100;

        // 2. Ambil data agregat dari attempt yang statusnya 'completed'
        $stmt = $this->db->prepare("
            SELECT 
                (SELECT COUNT(DISTINCT quiz_id) FROM quiz_attempts WHERE user_id = ? AND status = 'completed') AS completed_count,
                (SELECT SUM(max_s) FROM (SELECT MAX(score) AS max_s FROM quiz_attempts WHERE user_id = ? AND status = 'completed' GROUP BY quiz_id) AS t) AS sum_score,
                (SELECT AVG(max_s) FROM (SELECT MAX(score) AS max_s FROM quiz_attempts WHERE user_id = ? AND status = 'completed' GROUP BY quiz_id) AS t) AS avg_score
        ");
        $stmt->bind_param("iii", $userId, $userId, $userId);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();

        $completedCount = (int)($res['completed_count'] ?? 0);
        $totalScore     = (float)($res['sum_score'] ?? 0);
        $averageScore   = round((float)($res['avg_score'] ?? 0), 2);

        $completionRate   = $totalQuiz > 0 ? round(($completedCount / $totalQuiz) * 100) : 0;
        $accumulationRate = $maxScore > 0 ? round(($totalScore / $maxScore) * 100) : 0;

        return [
            'completed'         => $completedCount,
            'total'             => $totalQuiz,
            'completion_rate'   => $completionRate,
            'average_score'     => $averageScore,
            'total_score'       => $totalScore,
            'max_score'         => $maxScore,
            'accumulation_rate' => $accumulationRate
        ];
    }

    /*
    =====================================================
    CATEGORIES (Struktur Baru)
    =====================================================
    */
    private function getCategories(
        int $levelId,
        int $userId,
        string $selectedProgress = 'all'
    ) {
        $categories = [];

        $stmt = $this->db->prepare("
            SELECT *
            FROM quiz_categories
            WHERE level_id = ?
            AND status = 1
            ORDER BY sort_order ASC
        ");
        $stmt->bind_param("i", $levelId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($category = $result->fetch_assoc()) {
            $categoryId = (int)$category['id'];

            // Ambil seluruh quiz asli untuk perhitungan statistik kategori
            $allQuizzes = $this->getQuizzes($categoryId, $userId, 'all');
            $totalQuiz  = count($allQuizzes);

            if ($totalQuiz == 0) {
                continue;
            }

            $completedQuiz = 0;
            $totalScore    = 0;

            foreach ($allQuizzes as $q) {
                if ($q['is_completed']) {
                    $completedQuiz++;
                    $totalScore += $q['best_score'];
                }
            }

            $maxScore = $totalQuiz * 100;

            $completionRate   = round(($completedQuiz / $totalQuiz) * 100);
            $averageScore     = $completedQuiz > 0 ? round($totalScore / $completedQuiz, 2) : 0;
            $accumulationRate = $maxScore > 0 ? round(($totalScore / $maxScore) * 100) : 0;

            $category['total_quiz']        = $totalQuiz;
            $category['completed_quiz']    = $completedQuiz;
            $category['completion_rate']   = $completionRate;
            $category['average_score']     = $averageScore;
            $category['total_score']       = $totalScore;
            $category['max_score']         = $maxScore;
            $category['accumulation_rate'] = $accumulationRate;
            $category['progress']          = $completionRate; // Kompatibilitas tampilan

            // Filter kuis jika user memilih dropdown progress tertentu
            if ($selectedProgress === 'completed') {
                $category['quizzes'] = array_values(array_filter($allQuizzes, fn($q) => $q['is_completed']));
            } elseif ($selectedProgress === 'uncompleted') {
                $category['quizzes'] = array_values(array_filter($allQuizzes, fn($q) => !$q['is_completed']));
            } else {
                $category['quizzes'] = $allQuizzes;
            }

            if ($selectedProgress !== 'all' && empty($category['quizzes'])) {
                continue;
            }

            $categories[] = $category;
        }

        return $categories;
    }

    /*
    =====================================================
    QUIZZES (Murni Berbasis Status Completed)
    =====================================================
    */
    private function getQuizzes(
        int $categoryId,
        int $userId,
        string $selectedProgress = 'all'
    ) {
        $quizzes = [];

        $stmt = $this->db->prepare("
            SELECT *
            FROM quizzes
            WHERE category_id = ?
            AND status = 1
            ORDER BY sort_order ASC
        ");
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($quiz = $result->fetch_assoc()) {
            $quizId = (int)$quiz['id'];

            $statStmt = $this->db->prepare("
                SELECT 
                    COALESCE(MAX(score), 0) AS best_score,
                    COUNT(id) AS attempts,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_attempts
                FROM quiz_attempts
                WHERE quiz_id = ? AND user_id = ?
            ");
            $statStmt->bind_param("ii", $quizId, $userId);
            $statStmt->execute();
            $stat = $statStmt->get_result()->fetch_assoc();

            $bestScore   = (float)($stat['best_score'] ?? 0);
            $attempts    = (int)($stat['attempts'] ?? 0);
            $isCompleted = ((int)($stat['completed_attempts'] ?? 0)) > 0;

            $quiz['best_score']   = $bestScore;
            $quiz['score']        = $bestScore;
            $quiz['attempts']     = $attempts;
            $quiz['is_completed'] = $isCompleted;

            if ($selectedProgress == 'completed' && !$isCompleted) {
                continue;
            }
            if ($selectedProgress == 'uncompleted' && $isCompleted) {
                continue;
            }

            $quizzes[] = $quiz;
        }

        return $quizzes;
    }

    /*
    =====================================================
    STATISTIK QUIZ PER USER (Detail Preview)
    =====================================================
    */
    public function getQuizStatistic(
        int $quizId,
        int $userId
    ) {
        $stmt = $this->db->prepare("
            SELECT
                MAX(score) AS best_score,
                COUNT(*) AS total_attempts,
                MAX(created_at) AS last_attempt
            FROM quiz_attempts
            WHERE quiz_id = ?
            AND user_id = ?
            AND status = 'completed'
        ");

        $stmt->bind_param("ii", $quizId, $userId);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        $bestScore = (float)($row['best_score'] ?? 0);
        $totalAttempts = (int)($row['total_attempts'] ?? 0);

        return [
            'best_score'     => $bestScore,
            'total_attempts' => $totalAttempts,
            'last_attempt'   => $row['last_attempt'],
            'status'         => $totalAttempts > 0 ? 'Selesai' : 'Belum Pernah'
        ];
    }

    /*
    =====================================================
    RIWAYAT ATTEMPT USER
    =====================================================
    */
    public function getAttemptHistory(
        int $quizId,
        int $userId
    ) {
        $stmt = $this->db->prepare("
            SELECT
                id,
                score,
                created_at
            FROM quiz_attempts
            WHERE quiz_id = ?
            AND user_id = ?
            AND status = 'completed'
            ORDER BY created_at DESC
        ");

        $stmt->bind_param("ii", $quizId, $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /*
    =====================================================
    DETAIL QUIZ
    =====================================================
    */
    public function findBySlug(string $slug)
    {
        $stmt = $this->db->prepare("
            SELECT
                q.*,
                qc.level_id,
                qc.name AS category_name,
                l.name AS level_name
            FROM quizzes q
            JOIN quiz_categories qc
                ON qc.id = q.category_id
            JOIN levels l
                ON l.id = qc.level_id
            WHERE q.slug = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $slug);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /*
    =====================================================
    QUESTIONS
    =====================================================
    */
    public function getQuestions(int $quizId)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM quiz_questions
            WHERE quiz_id = ?
            ORDER BY sort_order ASC
        ");

        $stmt->bind_param("i", $quizId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /*
    =====================================================
    SIDEBAR QUIZ
    =====================================================
    */
    public function getSidebarQuiz(
        int $levelId,
        int $userId,
        int $activeQuizId
    ) {
        $sidebar = [];

        $stmt = $this->db->prepare("
            SELECT *
            FROM quiz_categories
            WHERE level_id = ?
            AND status = 1
            ORDER BY sort_order ASC
        ");

        $stmt->bind_param("i", $levelId);
        $stmt->execute();

        $categories = $stmt->get_result();

        while ($category = $categories->fetch_assoc()) {
            $item = [
                'id'      => $category['id'],
                'name'    => $category['name'],
                'quizzes' => []
            ];

            $quizStmt = $this->db->prepare("
                SELECT *
                FROM quizzes
                WHERE category_id = ?
                AND status = 1
                ORDER BY sort_order ASC
            ");

            $quizStmt->bind_param("i", $category['id']);
            $quizStmt->execute();

            $quizResult = $quizStmt->get_result();

            while ($quiz = $quizResult->fetch_assoc()) {
                $qStat = $this->getQuizStatistic($quiz['id'], $userId);

                $item['quizzes'][] = [
                    'id'        => $quiz['id'],
                    'title'     => $quiz['title'],
                    'slug'      => $quiz['slug'],
                    'score'     => $qStat['best_score'],
                    'completed' => $qStat['total_attempts'] > 0,
                    'active'    => $quiz['id'] == $activeQuizId
                ];
            }

            $sidebar[] = $item;
        }

        return $sidebar;
    }

    /*
    =====================================================
    RESET PROGRESS
    =====================================================
    */
    public function resetProgress(int $userId)
    {
        $stmtAnswers = $this->db->prepare("
            DELETE a FROM quiz_attempt_answers a
            JOIN quiz_attempts qa ON a.attempt_id = qa.id
            WHERE qa.user_id = ?
        ");
        $stmtAnswers->bind_param("i", $userId);
        $stmtAnswers->execute();

        $stmtAttempts = $this->db->prepare("
            DELETE FROM quiz_attempts
            WHERE user_id = ?
        ");
        $stmtAttempts->bind_param("i", $userId);
        
        return $stmtAttempts->execute();
    }

    /*
    =====================================================
    ATTEMPT ANSWERS & STATE METHODS
    =====================================================
    */
    public function saveAttemptQuestionState(array $data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO quiz_attempt_answers
            (
                attempt_id,
                question_id,
                question_order,
                shuffled_options,
                computed_correct_answer,
                created_at
            )
            VALUES
            (?, ?, ?, ?, ?, NOW())
        ");

        $stmt->bind_param(
            "iiiss",
            $data['attempt_id'],
            $data['question_id'],
            $data['question_order'],
            $data['shuffled_options'],
            $data['computed_correct_answer']
        );
        return $stmt->execute();
    }

    public function updateAttemptAnswer(int $attemptId, int $questionId, ?string $selectedAnswer, int $isCorrect)
    {
        $stmt = $this->db->prepare("
            UPDATE quiz_attempt_answers
            SET selected_answer = ?,
                is_correct = ?
            WHERE attempt_id = ? AND question_id = ?
        ");
        $stmt->bind_param("siii", $selectedAnswer, $isCorrect, $attemptId, $questionId);
        return $stmt->execute();
    }

    public function getAttemptQuestionsWithState(int $attemptId)
    {
        $stmt = $this->db->prepare("
            SELECT q.*, a.question_order, a.shuffled_options, a.computed_correct_answer
            FROM quiz_attempt_answers a
            JOIN quiz_questions q ON q.id = a.question_id
            WHERE a.attempt_id = ?
            ORDER BY a.question_order ASC
        ");
        $stmt->bind_param("i", $attemptId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getReviewQuestionsOrdered(int $attemptId)
    {
        $stmt = $this->db->prepare("
            SELECT
                q.*,
                a.computed_correct_answer AS correct_answer,
                a.selected_answer,
                a.is_correct,
                a.shuffled_options,
                a.question_order
            FROM quiz_attempt_answers a
            JOIN quiz_questions q
                ON q.id = a.question_id
            WHERE a.attempt_id = ?
            ORDER BY a.question_order ASC
        ");

        $stmt->bind_param("i", $attemptId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAttempt(int $attemptId, int $userId)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM quiz_attempts
            WHERE id = ?
            AND user_id = ?
            LIMIT 1
        ");

        $stmt->bind_param("ii", $attemptId, $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}