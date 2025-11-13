<?php
namespace App\Models;

use CodeIgniter\Model;

class HealthRecordModel extends Model
{
    protected $table = 'health_records';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'date', 'weight', 'blood_pressure_systolic', 'blood_pressure_diastolic', 'heart_rate', 'sleep_hours', 'sleep_quality', 'activity_minutes', 'mood', 'food_intake', 'water_intake', 'steps_count', 'notes'];
    protected $useTimestamps = true;

    public function getUserHealthTrends($userId, $period = '30 days')
    {
        $startDate = date('Y-m-d', strtotime("-$period"));
        
        return $this->where('user_id', $userId)
                    ->where('date >=', $startDate)
                    ->orderBy('date', 'ASC')
                    ->findAll();
    }

    public function getTodayRecord($userId)
    {
        return $this->where('user_id', $userId)
                    ->where('date', date('Y-m-d'))
                    ->first();
    }

    public function calculateHealthScore($userId)
    {
        $recentData = $this->getUserHealthTrends($userId, '7 days');
        
        if (empty($recentData)) return 0;
        
        $score = 0;
        $factors = 0;
        
        foreach ($recentData as $record) {
            if ($record['weight']) {
                $userModel = new UserModel();
                $user = $userModel->find($userId);
                $score += $this->calculateWeightScore($record['weight'], $user['height']);
                $factors++;
            }
            
            if ($record['blood_pressure_systolic'] && $record['blood_pressure_diastolic']) {
                $score += $this->calculateBPScore($record['blood_pressure_systolic'], $record['blood_pressure_diastolic']);
                $factors++;
            }
            
            if ($record['sleep_hours']) {
                $score += $this->calculateSleepScore($record['sleep_hours'], $record['sleep_quality']);
                $factors++;
            }
            
            if ($record['activity_minutes']) {
                $score += $this->calculateActivityScore($record['activity_minutes']);
                $factors++;
            }
        }
        
        return $factors > 0 ? round($score / $factors) : 0;
    }
    
    private function calculateWeightScore($weight, $height)
    {
        if ($height <= 0) return 50;
        $bmi = $weight / (($height/100) * ($height/100));
        
        if ($bmi >= 18.5 && $bmi <= 24.9) return 100;
        elseif ($bmi >= 25 && $bmi <= 29.9) return 70;
        elseif ($bmi >= 30) return 50;
        else return 60;
    }
    
    private function calculateBPScore($systolic, $diastolic)
    {
        if ($systolic < 120 && $diastolic < 80) return 100;
        elseif ($systolic < 130 && $diastolic < 85) return 80;
        elseif ($systolic < 140 && $diastolic < 90) return 60;
        else return 40;
    }
    
    private function calculateSleepScore($hours, $quality)
    {
        $qualityScores = ['poor' => 40, 'fair' => 60, 'good' => 80, 'excellent' => 100];
        $qualityScore = $quality ? $qualityScores[$quality] : 50;
        $hourScore = ($hours >= 7 && $hours <= 9) ? 100 : (($hours >= 6 || $hours <= 10) ? 70 : 50);
        return ($hourScore + $qualityScore) / 2;
    }
    
    private function calculateActivityScore($minutes)
    {
        if ($minutes >= 30) return 100;
        elseif ($minutes >= 20) return 80;
        elseif ($minutes >= 10) return 60;
        else return 40;
    }

    public function getWeeklySummary($userId)
    {
        $startDate = date('Y-m-d', strtotime('-7 days'));
        
        $data = $this->selectAvg('weight', 'avg_weight')
                    ->selectAvg('blood_pressure_systolic', 'avg_bp_systolic')
                    ->selectAvg('blood_pressure_diastolic', 'avg_bp_diastolic')
                    ->selectAvg('sleep_hours', 'avg_sleep')
                    ->selectAvg('activity_minutes', 'avg_activity')
                    ->selectAvg('steps_count', 'avg_steps')
                    ->where('user_id', $userId)
                    ->where('date >=', $startDate)
                    ->first();
        
        return $data;
    }
}