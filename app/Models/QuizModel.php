<?php

class QuizModel extends Model
{/*
=====================================================
CREATE ATTEMPT
=====================================================
*/

public function createAttempt(
    int $userId,
    int $quizId
)
{
    $stmt = $this->db->prepare("
        INSERT INTO quiz_attempts
        (
            user_id,
            quiz_id,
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
            0,
            0,
            0,
            0,
            0,
            NOW(),
            NOW()
        )
    ");

    $stmt->bind_param(
        "ii",
        $userId,
        $quizId
    );

    $stmt->execute();

    return $this->db->insert_id;
}
    /*
    ======================================================
    LEVEL + CATEGORY + QUIZ
    ======================================================
    */
    public function getLevelsWithCategories(
        int $userId,
        ?int $selectedLevel = null,
        string $selectedProgress = 'all'
    ) {
        $levels = [];

        if ($selectedLevel) {
            $stmt = $this->db->prepare("
                SELECT *
                FROM levels
                WHERE id = ?
                AND status = 1
                LIMIT 1
            ");
            $stmt->bind_param("i", $selectedLevel);
        } else {
            $stmt = $this->db->prepare("
                SELECT *
                FROM levels
                WHERE status = 1
                ORDER BY sort_order ASC
            ");
        }

        $stmt->execute();
        $result = $stmt->get_result();

        while ($level = $result->fetch_assoc()) {
            $level['categories'] = $this->getCategories(
                (int)$level['id'],
                $userId,
                $selectedProgress
            );

            /*
            Jangan tampilkan level kosong
            */
            if (!empty($level['categories'])) {
                $levels[] = $level;
            }
        }

        return $levels;
    }

    /*
    ======================================================
    CATEGORY
    ======================================================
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
            $category['quizzes'] = $this->getQuizzes(
                (int)$category['id'],
                $userId,
                $selectedProgress
            );

            if (empty($category['quizzes'])) {
                continue;
            }

            $completed = 0;
            $totalScore = 0;

            foreach ($category['quizzes'] as $quiz) {
                if ($quiz['is_completed']) {
                    $completed++;
                }
                $totalScore += $quiz['score'];
            }

            $category['total_quiz'] = count($category['quizzes']);
            $category['completed_quiz'] = $completed;

            $category['progress'] = $category['total_quiz'] > 0
                ? round(($completed / $category['total_quiz']) * 100)
                : 0;

            $category['average_score'] = $category['total_quiz'] > 0
                ? round($totalScore / $category['total_quiz'])
                : 0;

            $category['total_score'] = $totalScore;

            $categories[] = $category;
        }

        return $categories;
    }

    /*
    ======================================================
    QUIZZES
    ======================================================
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
            $quiz['score'] = $this->getBestScore(
                (int)$quiz['id'],
                $userId
            );

            $quiz['attempts'] = $this->getAttempts(
                (int)$quiz['id'],
                $userId
            );

            $quiz['is_completed'] = $quiz['score'] >= 75;

            /*
            FILTER
            */
            if (
                $selectedProgress == 'completed'
                && !$quiz['is_completed']
            ) {
                continue;
            }

            if (
                $selectedProgress == 'uncompleted'
                && $quiz['is_completed']
            ) {
                continue;
            }

            $quizzes[] = $quiz;
        }

        return $quizzes;
    }

    /*
    ======================================================
    BEST SCORE
    ======================================================
    */
    public function getBestScore(
        int $quizId,
        int $userId
    ) {
        $stmt = $this->db->prepare("
            SELECT MAX(score) AS score
            FROM quiz_attempts
            WHERE quiz_id = ?
            AND user_id = ?
        ");

        $stmt->bind_param(
            "ii",
            $quizId,
            $userId
        );

        $stmt->execute();

        $row = $stmt
            ->get_result()
            ->fetch_assoc();

        return (int)($row['score'] ?? 0);
    }

    /*
    ======================================================
    ATTEMPTS
    ======================================================
    */
    public function getAttempts(
        int $quizId,
        int $userId
    ) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM quiz_attempts
            WHERE quiz_id = ?
            AND user_id = ?
        ");

        $stmt->bind_param(
            "ii",
            $quizId,
            $userId
        );

        $stmt->execute();

        return (int)$stmt
            ->get_result()
            ->fetch_assoc()['total'];
    }

    /*
    ======================================================
    STATISTIK QUIZ PER USER (UNTUK PREVIEW)
    ======================================================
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
        ");

        $stmt->bind_param(
            "ii",
            $quizId,
            $userId
        );

        $stmt->execute();

        $row = $stmt
            ->get_result()
            ->fetch_assoc();

        $bestScore = (int)($row['best_score'] ?? 0);

        return [
            'best_score'     => $bestScore,
            'total_attempts' => (int)($row['total_attempts'] ?? 0),
            'last_attempt'   => $row['last_attempt'],
            'status'         => $bestScore >= 75
                                    ? 'Lulus'
                                    : (
                                        $bestScore > 0
                                        ? 'Belum Lulus'
                                        : 'Belum Pernah'
                                    )
        ];
    }

    /*
    ======================================================
    RIWAYAT ATTEMPT USER (UNTUK PREVIEW)
    ======================================================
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
            ORDER BY created_at DESC
        ");

        $stmt->bind_param(
            "ii",
            $quizId,
            $userId
        );

        $stmt->execute();

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /*
    ======================================================
    DETAIL QUIZ (WITH JOIN TO CATEGORY & LEVEL)
    ======================================================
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

        return $stmt
            ->get_result()
            ->fetch_assoc();
    }

    /*
    ======================================================
    QUESTIONS
    ======================================================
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

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /*
    ======================================================
    SIDEBAR QUIZ
    ======================================================
    */
    public function getSidebarQuiz(
        int $levelId,
        int $userId,
        int $activeQuizId
    ) {
        $sidebar = [];

        /*
        ==============================
        CATEGORY
        ==============================
        */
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

            /*
            ==============================
            QUIZ
            ==============================
            */
            $quizStmt = $this->db->prepare("
                SELECT *
                FROM quizzes
                WHERE category_id = ?
                AND status = 1
                ORDER BY sort_order ASC
            ");

            $quizStmt->bind_param(
                "i",
                $category['id']
            );

            $quizStmt->execute();

            $quizResult = $quizStmt->get_result();

            while ($quiz = $quizResult->fetch_assoc()) {

                $score = $this->getBestScore(
                    $quiz['id'],
                    $userId
                );

                $attempts = $this->getAttempts(
                    $quiz['id'],
                    $userId
                );

                $item['quizzes'][] = [
                    'id'         => $quiz['id'],
                    'title'      => $quiz['title'],
                    'slug'       => $quiz['slug'],
                    'score'      => $score,
                    'completed'  => $attempts > 0,
                    'active'     => $quiz['id'] == $activeQuizId
                ];
            }

            $sidebar[] = $item;
        }

        return $sidebar;
    }

    /*
    ======================================================
    OVERALL PROGRESS
    ======================================================
    */
    public function getOverallProgress(int $userId)
    {
        $row = $this->db
            ->query("
                SELECT COUNT(*) AS total
                FROM quizzes
                WHERE status = 1
            ")
            ->fetch_assoc();

        $total = (int)$row['total'];

        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT quiz_id) AS total
            FROM quiz_attempts
            WHERE user_id = ?
            AND score >= 75
        ");

        $stmt->bind_param("i", $userId);

        $stmt->execute();

        $completed = (int)$stmt
            ->get_result()
            ->fetch_assoc()['total'];

        return [
            'total'     => $total,
            'completed' => $completed,
            'progress'  => $total > 0
                            ? round(($completed / $total) * 100)
                            : 0
        ];
    }

    /*
    ======================================================
    RESET PROGRESS
    ======================================================
    */
    public function resetProgress(int $userId)
    {
        $stmt = $this->db->prepare("
            DELETE
            FROM quiz_attempts
            WHERE user_id = ?
        ");

        $stmt->bind_param("i", $userId);

        return $stmt->execute();
    }
    
}