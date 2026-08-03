<?php

class ConversationModel extends Model
{
    public function getConversationTree()
    {
        $categories = [];

        $categoryQuery = mysqli_query($this->db, "
            SELECT *
            FROM conversation_categories
            WHERE status = 1
            ORDER BY sort_order ASC
        ");

        while ($category = mysqli_fetch_assoc($categoryQuery)) {

            $categoryId = $category['id'];

            $conversationQuery = mysqli_query($this->db, "
                SELECT *
                FROM conversations
                WHERE category_id = {$categoryId}
                AND status = 1
                ORDER BY sort_order ASC
            ");

            $conversations = [];

            while ($conversation = mysqli_fetch_assoc($conversationQuery)) {

                $conversation['is_completed'] = false;
                $conversation['score'] = 0;

                $conversations[] = $conversation;
            }

            $category['conversations'] = $conversations;

            $category['total_conversation'] = count($conversations);
            $category['completed_conversation'] = 0;
            $category['progress'] = 0;

            $categories[] = $category;
        }

        return $categories;
    }

    public function overallProgress()
    {
        $result = mysqli_query($this->db,"
            SELECT COUNT(*) total
            FROM conversations
            WHERE status = 1
        ");

        $row = mysqli_fetch_assoc($result);

        return [
            'total' => (int)$row['total'],
            'completed' => 0,
            'progress' => 0
        ];
    }

    public function getConversation($id)
    {
        $id = (int)$id;

        $result = mysqli_query($this->db,"
            SELECT *
            FROM conversations
            WHERE id = {$id}
            LIMIT 1
        ");

        return mysqli_fetch_assoc($result);
    }

    public function getLines($conversationId)
    {
        $conversationId = (int)$conversationId;

        $result = mysqli_query($this->db,"
            SELECT *
            FROM conversation_lines
            WHERE conversation_id = {$conversationId}
            ORDER BY sort_order ASC
        ");

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}