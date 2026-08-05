<?php

class LearningProgressModel extends Model
{
    /**
     * Menemukan data progress spesifik berdasarkan user_id, module, & item_id
     */
    public function find($userId, $module, $itemId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM user_learning_progress 
            WHERE user_id = ? AND module = ? AND item_id = ? 
            LIMIT 1
        ");
        $stmt->bind_param("isi", $userId, $module, $itemId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Menandai item sedang dibaca / dilihat (update last_viewed)
     */
    public function markAsRead($userId, $module, $itemId)
    {
        $existing = $this->find($userId, $module, $itemId);
        $type = ($module === 'flashcard') ? 'kanji' : 'material';

        if (!$existing) {
            $stmt = $this->db->prepare("
                INSERT INTO user_learning_progress (user_id, module, type, item_id, is_completed, last_viewed, created_at) 
                VALUES (?, ?, ?, ?, 0, NOW(), NOW())
            ");
            $stmt->bind_param("issi", $userId, $module, $type, $itemId);
        } else {
            $stmt = $this->db->prepare("
                UPDATE user_learning_progress 
                SET last_viewed = NOW(), updated_at = NOW() 
                WHERE user_id = ? AND module = ? AND item_id = ?
            ");
            $stmt->bind_param("isi", $userId, $module, $itemId);
        }
        return $stmt->execute();
    }

    /**
     * Toggle status diselesaikan / dipelajari (is_completed)
     */
    public function complete($userId, $module, $itemId)
    {
        $existing = $this->find($userId, $module, $itemId);
        $type = ($module === 'flashcard') ? 'kanji' : 'material';

        if (!$existing) {
            $stmt = $this->db->prepare("
                INSERT INTO user_learning_progress (user_id, module, type, item_id, is_completed, completed_at, created_at, updated_at) 
                VALUES (?, ?, ?, ?, 1, NOW(), NOW(), NOW())
            ");
            $stmt->bind_param("issi", $userId, $module, $type, $itemId);
        } else {
            $currentStatus = (int)($existing['is_completed'] ?? 0);
            $nextStatus = ($currentStatus === 1) ? 0 : 1;

            if ($nextStatus === 1) {
                $stmt = $this->db->prepare("
                    UPDATE user_learning_progress 
                    SET is_completed = 1, completed_at = NOW(), updated_at = NOW() 
                    WHERE user_id = ? AND module = ? AND item_id = ?
                ");
            } else {
                $stmt = $this->db->prepare("
                    UPDATE user_learning_progress 
                    SET is_completed = 0, completed_at = NULL, updated_at = NOW() 
                    WHERE user_id = ? AND module = ? AND item_id = ?
                ");
            }
            $stmt->bind_param("isi", $userId, $module, $itemId);
        }
        return $stmt->execute();
    }

    /**
     * Toggle status favorit (is_favorite)
     */
    public function favorite($userId, $module, $itemId)
    {
        $existing = $this->find($userId, $module, $itemId);
        $type = ($module === 'flashcard') ? 'kanji' : 'material';

        if (!$existing) {
            $stmt = $this->db->prepare("
                INSERT INTO user_learning_progress (user_id, module, type, item_id, is_favorite, created_at) 
                VALUES (?, ?, ?, ?, 1, NOW())
            ");
            $stmt->bind_param("issi", $userId, $module, $type, $itemId);
        } else {
            $nextStatus = ($existing['is_favorite'] == 1) ? 0 : 1;
            $stmt = $this->db->prepare("
                UPDATE user_learning_progress 
                SET is_favorite = ?, updated_at = NOW() 
                WHERE user_id = ? AND module = ? AND item_id = ?
            ");
            $stmt->bind_param("iisi", $nextStatus, $userId, $module, $itemId);
        }
        return $stmt->execute();
    }

    /**
     * Toggle status sembunyikan (hidden)
     */
    public function hide($userId, $module, $itemId)
    {
        $existing = $this->find($userId, $module, $itemId);
        $type = ($module === 'flashcard') ? 'kanji' : 'material';

        if (!$existing) {
            $stmt = $this->db->prepare("
                INSERT INTO user_learning_progress (user_id, module, type, item_id, hidden, created_at) 
                VALUES (?, ?, ?, ?, 1, NOW())
            ");
            $stmt->bind_param("issi", $userId, $module, $type, $itemId);
        } else {
            $nextStatus = ($existing['hidden'] == 1) ? 0 : 1;
            $stmt = $this->db->prepare("
                UPDATE user_learning_progress 
                SET hidden = ?, updated_at = NOW() 
                WHERE user_id = ? AND module = ? AND item_id = ?
            ");
            $stmt->bind_param("iisi", $nextStatus, $userId, $module, $itemId);
        }
        return $stmt->execute();
    }

    /**
     * Cek status apakah suatu item sudah selesai (return boolean)
     */
    public function isCompleted($userId, $module, $itemId)
    {
        $data = $this->find($userId, $module, $itemId);
        return isset($data['is_completed']) && $data['is_completed'] == 1;
    }

    /**
     * Hitung jumlah unik Kanji yang SUDAH DIPELAJARI (is_completed = 1) di level tertentu secara absolut
     */
    public function getLearnedCountByLevel($userId, $level)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT ulp.item_id) as total
            FROM user_learning_progress ulp
            JOIN kanji k ON ulp.item_id = k.id
            WHERE ulp.user_id = ? 
              AND ulp.module = 'flashcard' 
              AND UPPER(k.jlpt_level) = UPPER(?) 
              AND ulp.is_completed = 1
        ");
        $stmt->bind_param("is", $userId, $level);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return (int)($res['total'] ?? 0);
    }

    /**
     * Hitung jumlah seluruh Kanji yang SUDAH DIPELAJARI (is_completed = 1) untuk semua level (ALL)
     */
    public function getLearnedCountAll($userId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT item_id) as total
            FROM user_learning_progress
            WHERE user_id = ? 
              AND module = 'flashcard' 
              AND is_completed = 1
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return (int)($res['total'] ?? 0);
    }

    /**
     * Reset seluruh progress user pada level tertentu
     */
    public function resetProgressByLevel($userId, $level)
    {
        $stmt = $this->db->prepare("
            DELETE ulp FROM user_learning_progress ulp
            JOIN kanji k ON ulp.item_id = k.id
            WHERE ulp.user_id = ? 
              AND ulp.module = 'flashcard' 
              AND UPPER(k.jlpt_level) = UPPER(?)
        ");
        $stmt->bind_param("is", $userId, $level);
        return $stmt->execute();
    }

    /**
     * Reset seluruh progress user secara global
     */
    public function resetAllProgress($userId, $module = 'flashcard')
    {
        $stmt = $this->db->prepare("
            DELETE FROM user_learning_progress 
            WHERE user_id = ? AND module = ?
        ");
        $stmt->bind_param("is", $userId, $module);
        return $stmt->execute();
    }
    /**
 * Reset progress berdasarkan daftar ID item
 */
public function resetByItemIds(int $userId, string $module, array $itemIds): bool
{
    if (empty($itemIds)) {
        return true;
    }

    // Buat placeholder (?,?,?) sesuai jumlah ID di array
    $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
    $types = 'is' . str_repeat('i', count($itemIds));

    $stmt = $this->db->prepare("
        DELETE FROM user_learning_progress 
        WHERE user_id = ? AND module = ? AND item_id IN ($placeholders)
    ");

    $params = array_merge([$userId, $module], $itemIds);
    $stmt->bind_param($types, ...$params);

    return $stmt->execute();
}
}