<?php

class MaterialController extends Controller
{
    private MaterialCategoryModel $category;
    private MaterialModel $material;
    private MaterialSectionModel $section;

    public function __construct()
    {
        // Menggunakan model helper yang sudah Anda buat
        $this->category = model('MaterialCategoryModel');
        $this->material = model('MaterialModel');
        $this->section = model('MaterialSectionModel');
    }

    /**
     * Menampilkan detail materi berdasarkan slug
     */
    public function show(string $slug)
    {
        // 1. Ambil data material menggunakan model yang sudah di-instantiate di __construct
        $material = $this->material->findBySlug($slug);

        // 2. Proteksi jika materi tidak ditemukan di database
        if (!$material) {
            Router::error404();
        }

        // 3. Ambil semua section yang berhubungan dengan materi ini
        $sections = $this->section->getByMaterial($material['id']);

        $pageTitle = $material['title'];

        // 4. Render ke view 'material-detail' dengan membawa data yang dibutuhkan
        $this->render(
            'material-detail',
            compact(
                'pageTitle',
                'material',
                'sections'
            )
        );
    }

    /**
     * Halaman utama daftar kategori materi
     */
    public function index()
    {
        $categories = $this->category->getAll();
    
        foreach ($categories as &$category) {
    
            $category['materials'] = $this->material->getByCategory(
                $category['id']
            );
    
        }
    
        $pageTitle = "Materi Pembelajaran";
    
        $this->render(
            'list',
            compact(
                'pageTitle',
                'categories'
            )
        );
    }

    /**
     * Semua materi pada kategori
     */
    public function materials($categoryId)
    {
        return $this->material->getByCategory($categoryId);
    }

    /**
     * Semua section pada materi
     */
    public function sections($materialId)
    {
        return $this->section->getByMaterial($materialId);
    }
}