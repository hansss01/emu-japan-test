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
    USER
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

        $selectedLevel    = !empty($_GET['level']) ? (int)$_GET['level'] : null;
        $selectedProgress = $_GET['progress'] ?? 'all';

        // Ambil seluruh data level (Kategori dan statistik progress sudah dihitung otomatis di Model)
        $levels = $this->quiz->getLevelsWithCategories(
            $userId,
            null, 
            $selectedProgress
        );

        // Jika user memilih level tertentu pada filter, saring level untuk tampilan list di bawah
        $filteredLevels = $levels;
        if ($selectedLevel) {
            $filteredLevels = array_filter($levels, function($lvl) use ($selectedLevel) {
                return (int)$lvl['id'] === $selectedLevel;
            });
        }

        $overall = $this->quiz->getOverallProgress($userId);

        $pageTitle = "Quiz Bahasa Jepang";

        $this->render(
            'quiz',
            compact(
                'pageTitle',
                'levels',          
                'filteredLevels', 
                'overall',
                'selectedLevel',
                'selectedProgress'
            )
        );
    }

    /*
    =====================================================
    PREVIEW QUIZ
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

        $quizStatistic = $this->quiz->getQuizStatistic(
            $quiz['id'],
            $userId
        );

        $attemptHistory = $this->quiz->getAttemptHistory(
            $quiz['id'],
            $userId
        );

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

    public function start($slug)
    {
        $userId = $this->getUserId();

        $quiz = $this->quiz->findBySlug($slug);

        if (!$quiz) {
            Router::error404();
            return;
        }

        $questions = $this->quiz->getQuestions($quiz['id']);

        if (!$questions) {
            die("Quiz belum memiliki soal.");
        }

        shuffle($questions);

        $attemptId = $this->quiz->createAttempt(
            $userId,
            $quiz['id']
        );

        foreach ($questions as $index => &$q) {
            $options = [];
            if (!empty($q['option_a'])) $options['A'] = $q['option_a'];
            if (!empty($q['option_b'])) $options['B'] = $q['option_b'];
            if (!empty($q['option_c'])) $options['C'] = $q['option_c'];
            if (!empty($q['option_d'])) $options['D'] = $q['option_d'];
            if (!empty($q['option_e'])) $options['E'] = $q['option_e'];

            $keys = array_keys($options);
            shuffle($keys);

            $shuffledOptions = [];
            $mappingKeys = ['A', 'B', 'C', 'D', 'E'];
            $newCorrectAnswer = $q['correct_answer'];

            foreach ($keys as $i => $oldKey) {
                $newKey = $mappingKeys[$i] ?? 'A';
                $shuffledOptions[$newKey] = $options[$oldKey];

                if (trim($options[$oldKey]) === trim($q['correct_answer']) || $oldKey === $q['correct_answer']) {
                    $newCorrectAnswer = $newKey;
                }
            }

            $q['shuffled_options'] = $shuffledOptions;
            $q['computed_correct_answer'] = $newCorrectAnswer;

            $this->quiz->saveAttemptQuestionState([
                'attempt_id' => $attemptId,
                'question_id' => $q['id'],
                'question_order' => $index + 1,
                'shuffled_options' => json_encode($shuffledOptions),
                'computed_correct_answer' => $newCorrectAnswer
            ]);
        }
        unset($q);

        $_SESSION['active_quiz_attempt'] = [
            'attempt_id' => $attemptId,
            'quiz_id'    => $quiz['id'],
            'started_at' => time()
        ];

        $pageTitle = $quiz['title'];

        $this->render(
            'quiz-session',
            compact(
                'pageTitle',
                'quiz',
                'questions',
                'attemptId'
            )
        );
    }

    /*
    =====================================================
    SUBMIT QUIZ
    =====================================================
    */

    public function submit($slug)
    {
        $userId = $this->getUserId();
        $quiz = $this->quiz->findBySlug($slug);

        if (!$quiz) {
            Router::error404();
            return;
        }

        $attemptId = $_POST['attempt_id'] ?? ($_SESSION['active_quiz_attempt']['attempt_id'] ?? null);

        if (!$attemptId) {
            $_SESSION['flash_error'] = "Sesi kuis tidak valid.";
            Router::redirect("quiz/" . $slug);
            return;
        }

        $questions = $this->quiz->getAttemptQuestionsWithState((int)$attemptId);
        $submittedAnswers = $_POST['answers'] ?? [];

        $correctCount = 0;
        $wrongCount = 0;
        $totalQuestions = count($questions);

        foreach ($questions as $q) {
            $questionId = $q['id'];
            $selectedOption = $submittedAnswers[$questionId] ?? null;
            
            $correctAnswerLetter = $q['computed_correct_answer'] ?? $q['correct_answer']; 

            $shuffledOpts = is_string($q['shuffled_options'] ?? null) 
                ? json_decode($q['shuffled_options'], true) 
                : ($q['shuffled_options'] ?? []);

            $isCorrect = 0;

            if ($selectedOption !== null && trim($selectedOption) !== '') {
                $selectedText = $shuffledOpts[$selectedOption] ?? $selectedOption;
                $correctText  = $shuffledOpts[$correctAnswerLetter] ?? '';

                if (
                    trim($selectedOption) === trim($correctAnswerLetter) || 
                    (trim($selectedText) !== '' && trim($correctText) !== '' && trim($selectedText) === trim($correctText)) ||
                    trim($selectedOption) === trim($correctText)
                ) {
                    $isCorrect = 1;
                    $correctCount++;
                } else {
                    $wrongCount++;
                }
            } else {
                $wrongCount++;
            }

            $this->quiz->updateAttemptAnswer(
                (int)$attemptId,
                (int)$questionId,
                $selectedOption,
                $isCorrect
            );
        }

        $score = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;
        
        $startTime = $_SESSION['active_quiz_attempt']['started_at'] ?? time();
        $durationSeconds = time() - $startTime;
        if ($durationSeconds < 0) {
            $durationSeconds = 0;
        }

        $this->quiz->finishAttempt(
            (int)$attemptId,
            (float)$score,
            (int)$totalQuestions,
            (int)$correctCount,
            (int)$wrongCount,
            (int)$durationSeconds
        );

        unset($_SESSION['active_quiz_attempt']);

        Router::redirect("quiz/" . $slug . "/result/" . $attemptId);
    }

    /*
    =====================================================
    QUIZ RESULT & REVIEW
    =====================================================
    */

    public function result($slug, $attemptId)
    {
        $userId = $this->getUserId();

        $quiz = $this->quiz->findBySlug($slug);

        if (!$quiz) {
            Router::error404();
            return;
        }

        $attempt = $this->quiz->getAttempt(
            (int)$attemptId,
            $userId
        );

        if (!$attempt) {
            Router::error404();
            return;
        }

        if ($attempt['quiz_id'] != $quiz['id']) {
            Router::error404();
            return;
        }

        $questions = $this->quiz->getReviewQuestionsOrdered((int)$attemptId);

        foreach ($questions as &$q) {
            if (!empty($q['shuffled_options'])) {
                $q['shuffled_options'] = json_decode($q['shuffled_options'], true);
            }
        }
        unset($q);

        $sidebarQuiz = $this->quiz->getSidebarQuiz(
            $quiz['level_id'],
            $userId,
            $quiz['id']
        );

        $summary = [
            'score'    => $attempt['score'],
            'correct'  => $attempt['correct_answers'],
            'wrong'    => $attempt['wrong_answers'],
            'total'    => $attempt['total_questions'],
            'duration' => $attempt['duration_seconds']
        ];

        $pageTitle = "Review Quiz";

        $this->render(
            "quiz-result",
            compact(
                "pageTitle",
                "quiz",
                "attempt",
                "questions",
                "sidebarQuiz",
                "summary"
            )
        );
    }

    /*
    =====================================================
    RESET PROGRESS
    =====================================================
    */

    public function resetProgress()
    {
        $userId = $this->getUserId();

        $this->quiz->resetProgress($userId);

        Router::redirect("quiz");
    }
}