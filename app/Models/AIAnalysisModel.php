<?php
namespace App\Models;

use CodeIgniter\Model;

class AIAnalysisModel extends Model
{
    protected $table = 'ai_analysis';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'analysis_type', 'health_score', 'risk_level', 'trends', 'predictions', 'recommendations'];
    protected $useTimestamps = true;

    public function getLatestAnalysis($userId)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->first();
    }

    public function getAnalysisHistory($userId, $limit = 10)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}