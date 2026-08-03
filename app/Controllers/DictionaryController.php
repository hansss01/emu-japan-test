<?php

class DictionaryController extends Controller
{
    private DictionaryModel $dictionary;
    private DictionaryCategoryModel $category;
    private LearningProgressModel $progress; // Tambahan Properti Progress

    public function __construct()
    {
        $this->dictionary = model('DictionaryModel');
        $this->category = model('DictionaryCategoryModel');
        $this->progress = model('LearningProgressModel'); // Instantiate Progress Model
    }

    public function index()
    {
        $pageTitle = "Dictionary";
        
        // Membaca query string masukan parameters
        $keyword = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $level = $_GET['level'] ?? 'N5';
        $sort = $_GET['sort'] ?? 'ASC';

        $categories = $this->category->getAll();
        
        $words = $this->dictionary->search(
            $keyword,
            $category,
            $level,
            $sort
        );

        $randomWord = $this->dictionary->random($level);

        // FITUR MENYUNTIKKAN PROGRESS USER (Hardcode User ID = 1)
        $userId = 1;

        foreach ($words as &$word) {
            $prog = $this->progress->find(
                $userId,
                'dictionary',
                $word['id']
            );

            $word['is_completed'] = $prog['is_completed'] ?? 0;
            $word['is_favorite']  = $prog['is_favorite'] ?? 0;
            $word['hidden']       = $prog['hidden'] ?? 0;
        }
        unset($word);

        // Untuk Random Word
        if ($randomWord) {
            $prog = $this->progress->find(
                $userId,
                'dictionary',
                $randomWord['id']
            );

            $randomWord['is_completed'] = $prog['is_completed'] ?? 0;
            $randomWord['is_favorite']  = $prog['is_favorite'] ?? 0;
        }

        // FITUR REAL-TIME INTERCEPTOR:
        // Jika request mendeteksi header AJAX, potong rendering langsung ke fragmen list item saja
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            include template('dictionary-items.php');
            exit;
        }

        $this->render(
            'dictionary',
            compact(
                'pageTitle',
                'categories',
                'words',
                'keyword',
                'category',
                'level',
                'sort',
                'randomWord'
            )
        );
    }
}