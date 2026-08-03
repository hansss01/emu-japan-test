
<?php

class MaterialController extends Controller
{
    private MaterialCategoryModel $category;
    private MaterialModel $material;
    private LearningProgressModel $progress;

    public function __construct()
    {
        $this->category = model('MaterialCategoryModel');
        $this->material = model('MaterialModel');
        $this->progress = model('LearningProgressModel');
    }

    /**
     * Daftar materi
     */
    public function index()
    {
        $userId = $_SESSION['user_id'] ?? 1;

        $categories = $this->category->getWithMaterials($userId);

        $overall = $this->material->getOverallProgress($userId);

        $pageTitle = 'Materi Pembelajaran';

        $this->render(
            'material-list',
            compact(
                'pageTitle',
                'categories',
                'overall'
            )
        );
    }

    /**
     * Detail materi
     */
    public function show(string $slug)
    {
        $material = $this->material->findBySlug($slug);

        if (!$material) {
            Router::error404();
            return;
        }

        $userId = $_SESSION['user_id'] ?? 1;

        // Tandai sudah dibaca
        $this->progress->markAsRead(
            $userId,
            'material',
            (int) $material['id']
        );

        // Status selesai
        $isCompleted = $this->progress->isCompleted(
            $userId,
            'material',
            (int) $material['id']
        );

        // Materi sebelumnya
        $previous = $this->material->getPrevious(
            (int) $material['category_id'],
            (int) $material['sort_order']
        );

        // Materi berikutnya
        $next = $this->material->getNext(
            (int) $material['category_id'],
            (int) $material['sort_order']
        );

        // Semua materi dalam kategori yang sama
        $allMaterials = $this->material->getByCategory(
            (int) $material['category_id']
        );

        // Cari posisi materi aktif
        $currentIndex = 0;

        foreach ($allMaterials as $index => $item) {
            if ((int) $item['id'] === (int) $material['id']) {
                $currentIndex = $index;
                break;
            }
        }

        // Ambil 3 sebelum + aktif + 10 sesudah
        $sidebarMaterials = array_slice(
            $allMaterials,
            max(0, $currentIndex - 3),
            14
        );

        $pageTitle = $material['title'];

        $this->render(
            'material-detail',
            compact(
                'pageTitle',
                'material',
                'previous',
                'next',
                'isCompleted',
                'sidebarMaterials'
            )
        );
    }

    /**
     * Tandai materi selesai
     */
    public function complete(string $slug)
    {
        $material = $this->material->findBySlug($slug);

        if (!$material) {
            Router::error404();
            return;
        }

        $userId = $_SESSION['user_id'] ?? 1;

        $this->progress->complete(
            $userId,
            'material',
            (int) $material['id']
        );

        Router::redirect(
            'materials/' . $material['slug']
        );
    }
}

