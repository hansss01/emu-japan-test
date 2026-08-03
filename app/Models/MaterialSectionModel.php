<?php

class MaterialSectionModel extends Model
{
    /**
     * Mengambil semua section berdasarkan ID Material (diurutkan berdasarkan sort_order)
     */
    public function getByMaterial(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT * 
            FROM material_sections 
            WHERE material_id = ? 
            ORDER BY sort_order ASC
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Mengambil satu data section berdasarkan ID
     */
    public function find($id)
    {
        $id = (int)$id;

        $result = $this->query("
            SELECT * 
            FROM material_sections 
            WHERE id = {$id} 
            LIMIT 1
        ");

        return $this->one($result);
    }

    /**
     * Menambahkan section baru ke dalam material
     */
    public function create(array $data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO material_sections 
            (material_id, title, icon, type, content, image, sort_order) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        // Antisipasi jika ada data opsional yang bernilai null
        $materialId = (int)$data['material_id'];
        $title      = $data['title'] ?? null;
        $icon       = $data['icon'] ?? null;
        $type       = $data['type'] ?? 'text';
        $content    = $data['content'] ?? null;
        $image      = $data['image'] ?? null;
        $sortOrder  = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        $stmt->bind_param(
            "isssssi", 
            $materialId, 
            $title, 
            $icon, 
            $type, 
            $content, 
            $image, 
            $sortOrder
        );

        return $stmt->execute();
    }

    /**
     * Memperbarui data section yang sudah ada
     */
    public function update(int $id, array $data)
    {
        $stmt = $this->db->prepare("
            UPDATE material_sections 
            SET title = ?, 
                icon = ?, 
                type = ?, 
                content = ?, 
                image = ?, 
                sort_order = ? 
            WHERE id = ?
        ");

        $title     = $data['title'] ?? null;
        $icon      = $data['icon'] ?? null;
        $type      = $data['type'] ?? 'text';
        $content   = $data['content'] ?? null;
        $image     = $data['image'] ?? null;
        $sortOrder = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        $stmt->bind_param(
            "sssssii", 
            $title, 
            $icon, 
            $type, 
            $content, 
            $image, 
            $sortOrder, 
            $id
        );

        return $stmt->execute();
    }

    /**
     * Menghapus section berdasarkan ID
     */
    public function delete(int $id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM material_sections 
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);
        
        return $stmt->execute();
    }
}