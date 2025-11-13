<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatbotModel extends Model
{
    protected $table = 'chatbot_conversations';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'user_message', 'ai_response', 'message_type'];
    protected $useTimestamps = true;

    public function getConversationHistory($userId, $limit = 20)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'ASC')
                    ->limit($limit)
                    ->findAll();
    }

    public function saveConversation($userId, $userMessage, $aiResponse, $type = 'general')
    {
        return $this->save([
            'user_id' => $userId,
            'user_message' => $userMessage,
            'ai_response' => $aiResponse,
            'message_type' => $type
        ]);
    }
}