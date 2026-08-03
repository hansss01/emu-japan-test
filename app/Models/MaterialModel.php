<?php

class MaterialModel extends Model
{
    /**
     * Mengambil semua materi aktif.
     */
    public function getAll()
    {
        $result = $this->query("
            SELECT
                m.*,
                mc.name AS category_name,
                mc.slug AS category_slug,
                l.name AS level_name,
                l.slug AS level_slug
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            LEFT JOIN levels l
                ON l.id = mc.level_id
            WHERE m.status = 1
              AND mc.status = 1
              AND l.status = 1
            ORDER BY
                l.sort_order ASC,
                mc.sort_order ASC,
                m.sort_order ASC,
                m.id ASC
        ");

        return $this->all($result);
    }

    /**
     * Mengambil materi berdasarkan kategori.
     */
    public function getByCategory(int $categoryId)
    {
        $stmt = $this->db->prepare("
            SELECT
                m.*,
                mc.name AS category_name,
                mc.slug AS category_slug,
                l.name AS level_name,
                l.slug AS level_slug
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            LEFT JOIN levels l
                ON l.id = mc.level_id
            WHERE m.category_id = ?
              AND m.status = 1
              AND mc.status = 1
              AND l.status = 1
            ORDER BY
                m.sort_order ASC,
                m.id ASC
        ");

        $stmt->bind_param("i", $categoryId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Mengambil satu materi berdasarkan ID.
     */
    public function find(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT
                m.*,
                mc.name AS category_name,
                mc.slug AS category_slug,
                mc.level_id,
                l.name AS level_name,
                l.slug AS level_slug
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            LEFT JOIN levels l
                ON l.id = mc.level_id
            WHERE m.id = ?
              AND m.status = 1
              AND mc.status = 1
              AND l.status = 1
            LIMIT 1
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Mengambil satu materi berdasarkan slug.
     */
    public function findBySlug(string $slug)
    {
        $stmt = $this->db->prepare("
            SELECT
                m.*,
                mc.name AS category_name,
                mc.slug AS category_slug,
                l.id AS level_id,
                l.name AS level_name,
                l.slug AS level_slug
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            INNER JOIN levels l
                ON l.id = mc.level_id
            WHERE m.slug = ?
              AND m.status = 1
              AND mc.status = 1
              AND l.status = 1
            LIMIT 1
        ");

        $stmt->bind_param("s", $slug);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Menghitung jumlah materi aktif dalam satu kategori.
     */
    public function countByCategory(int $categoryId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            WHERE m.category_id = ?
              AND m.status = 1
              AND mc.status = 1
        ");

        $stmt->bind_param("i", $categoryId);
        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();

        return (int) ($result['total'] ?? 0);
    }

    /**
     * Menghitung seluruh materi aktif.
     */
    public function total()
    {
        $result = $this->query("
            SELECT COUNT(*) AS total
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            WHERE m.status = 1
              AND mc.status = 1
        ");

        $data = $this->one($result);

        return (int) ($data['total'] ?? 0);
    }

    /**
     * Mengambil materi sebelumnya dalam kategori yang sama.
     */
    public function getPrevious(int $categoryId, int $sortOrder)
    {
        $stmt = $this->db->prepare("
            SELECT
                m.*,
                mc.name AS category_name,
                mc.slug AS category_slug
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            WHERE m.category_id = ?
              AND m.sort_order < ?
              AND m.status = 1
              AND mc.status = 1
            ORDER BY
                m.sort_order DESC,
                m.id DESC
            LIMIT 1
        ");

        $stmt->bind_param("ii", $categoryId, $sortOrder);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Mengambil materi berikutnya.
     */
    public function getNext(int $categoryId, int $sortOrder)
    {
        $stmt = $this->db->prepare("
            SELECT
                m.*,
                mc.name AS category_name,
                mc.slug AS category_slug
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            WHERE m.category_id = ?
              AND m.sort_order > ?
              AND m.status = 1
              AND mc.status = 1
            ORDER BY
                m.sort_order ASC,
                m.id ASC
            LIMIT 1
        ");

        $stmt->bind_param("ii", $categoryId, $sortOrder);
        $stmt->execute();

        $nextMaterial = $stmt->get_result()->fetch_assoc();

        if (!$nextMaterial) {
            $stmt = $this->db->prepare("
                SELECT
                    m.*,
                    mc.name AS category_name,
                    mc.slug AS category_slug
                FROM materials m
                INNER JOIN material_categories mc
                    ON mc.id = m.category_id
                WHERE mc.sort_order > (
                    SELECT sort_order
                    FROM material_categories
                    WHERE id = ?
                    LIMIT 1
                )
                AND m.status = 1
                AND mc.status = 1
                ORDER BY
                    mc.sort_order ASC,
                    m.sort_order ASC,
                    m.id ASC
                LIMIT 1
            ");

            $stmt->bind_param("i", $categoryId);
            $stmt->execute();

            $nextMaterial = $stmt->get_result()->fetch_assoc();
        }

        return $nextMaterial;
    }

    /**
     * Mengambil progress keseluruhan materi berdasarkan user.
     */
    public function getOverallProgress(int $userId = 1)
    {
        $module = 'material';

        $stmtTotal = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            WHERE m.status = 1
              AND mc.status = 1
        ");
        $stmtTotal->execute();
        $total = (int) ($stmtTotal->get_result()->fetch_assoc()['total'] ?? 0);

        $stmtCompleted = $this->db->prepare("
            SELECT COUNT(DISTINCT ulp.item_id) AS completed
            FROM user_learning_progress ulp
            INNER JOIN materials m
                ON m.id = ulp.item_id
            INNER JOIN material_categories mc
                ON mc.id = m.category_id
            WHERE ulp.user_id = ?
              AND ulp.module = ?
              AND ulp.is_completed = 1
              AND m.status = 1
              AND mc.status = 1
        ");

        $stmtCompleted->bind_param("is", $userId, $module);
        $stmtCompleted->execute();
        $completed = (int) ($stmtCompleted->get_result()->fetch_assoc()['completed'] ?? 0);

        $percentage = $total > 0 ? round(($completed / $total) * 100) : 0;

        return [
            'total'      => $total,
            'completed'  => $completed,
            'percentage' => $percentage
        ];
    }

    /**
     * Cek status materi selesai oleh user
     */
    public function isCompleted(int $userId, int $materialId): bool
    {
        $stmt = $this->db->prepare("
            SELECT id
            FROM user_learning_progress
            WHERE user_id = ?
              AND module = 'material'
              AND item_id = ?
              AND is_completed = 1
            LIMIT 1
        ");

        $stmt->bind_param("ii", $userId, $materialId);
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }
}