<?php

class MaterialCategoryModel extends Model
{
    /**
     * Semua kategori materi + progress
     */
    public function getAll(int $userId = 1)
    {
        $module = 'material';

        $stmt = $this->db->prepare("
            SELECT
                mc.id,
                mc.level_id,
                mc.name,
                mc.slug,
                mc.description,
                mc.sort_order,
                mc.status,
                mc.created_at,
                mc.updated_at,

                l.name AS level_name,

                COUNT(DISTINCT m.id) AS total_material,

                COUNT(
                    DISTINCT CASE
                        WHEN ulp.is_completed = 1
                        THEN ulp.item_id
                    END
                ) AS completed_material

            FROM material_categories mc

            INNER JOIN levels l
                ON l.id = mc.level_id

            LEFT JOIN materials m
                ON m.category_id = mc.id
                AND m.status = 1

            LEFT JOIN user_learning_progress ulp
                ON ulp.item_id = m.id
                AND ulp.user_id = ?
                AND ulp.module = ?

            WHERE mc.status = 1
              AND l.status = 1

            GROUP BY
                mc.id,
                mc.level_id,
                mc.name,
                mc.slug,
                mc.description,
                mc.sort_order,
                mc.status,
                mc.created_at,
                mc.updated_at,
                l.name

            ORDER BY
                l.sort_order ASC,
                mc.sort_order ASC
        ");

        $stmt->bind_param("is", $userId, $module);
        $stmt->execute();

        $categories = $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);

        foreach ($categories as &$category) {

            $total = (int) $category['total_material'];
            $completed = (int) $category['completed_material'];

            $category['progress'] = $total > 0
                ? round(($completed / $total) * 100)
                : 0;
        }

        unset($category);

        return $categories;
    }

    /**
     * Satu kategori
     */
    public function find(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT
                mc.*,
                l.name AS level_name
            FROM material_categories mc

            INNER JOIN levels l
                ON l.id = mc.level_id

            WHERE mc.id = ?
              AND mc.status = 1
              AND l.status = 1

            LIMIT 1
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Kategori + daftar materi
     */
    public function getWithMaterials(int $userId = 1)
    {
        $categories = $this->getAll($userId);

        $module = 'material';

        foreach ($categories as &$category) {

            $categoryId = (int) $category['id'];

            $stmt = $this->db->prepare("
                SELECT
                    m.id,
                    m.category_id,
                    m.title,
                    m.slug,
                    m.description,
                    m.sort_order,
                    m.status,
                    m.created_at,
                    m.updated_at,

                    IFNULL(
                        ulp.is_completed,
                        0
                    ) AS is_completed

                FROM materials m

                LEFT JOIN user_learning_progress ulp
                    ON ulp.item_id = m.id
                    AND ulp.user_id = ?
                    AND ulp.module = ?

                WHERE m.category_id = ?
                  AND m.status = 1

                ORDER BY
                    m.sort_order ASC,
                    m.id ASC
            ");

            $stmt->bind_param(
                "isi",
                $userId,
                $module,
                $categoryId
            );

            $stmt->execute();

            $category['materials'] = $stmt
                ->get_result()
                ->fetch_all(MYSQLI_ASSOC);
        }

        unset($category);

        return $categories;
    }
}