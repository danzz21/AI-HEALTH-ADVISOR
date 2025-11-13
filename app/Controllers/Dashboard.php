<?php
namespace App\Controllers;

use App\Models\HealthRecordModel;
use App\Models\UserModel;
use App\Models\AIAnalysisModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');
        $healthModel = new HealthRecordModel();
        $userModel = new UserModel();
        $aiModel = new AIAnalysisModel();
        
        $user = $userModel->find($userId);
        $todayRecord = $healthModel->getTodayRecord($userId);
        $recentRecords = $healthModel->getUserHealthTrends($userId, '7 days');
        $weeklySummary = $healthModel->getWeeklySummary($userId);
        $latestAnalysis = $aiModel->getLatestAnalysis($userId);
        
        // Calculate BMI
        $currentWeight = $todayRecord['weight'] ?? $user['initial_weight'];
        $bmi = $userModel->calculateBMI($currentWeight, $user['height']);
        $bmiData = $userModel->getBMICategory($bmi);
        
        $data = [
            'user' => $user,
            'todayRecord' => $todayRecord,
            'recentRecords' => $recentRecords,
            'weeklySummary' => $weeklySummary,
            'latestAnalysis' => $latestAnalysis,
            'healthScore' => $healthModel->calculateHealthScore($userId),
            'bmi' => round($bmi, 1),
            'bmiCategory' => $bmiData['category'],
            'bmiColor' => $bmiData['color']
        ];
        
        return view('dashboard/index', $data);
    }
    
    public function getChartData()
    {
        $userId = session()->get('user_id');
        $healthModel = new HealthRecordModel();
        
        $records = $healthModel->getUserHealthTrends($userId, '30 days');
        
        $chartData = [
            'dates' => [],
            'weight' => [],
            'blood_pressure_systolic' => [],
            'sleep' => [],
            'activity' => [],
            'steps' => []
        ];
        
        foreach ($records as $record) {
            $chartData['dates'][] = date('M j', strtotime($record['date']));
            $chartData['weight'][] = $record['weight'];
            $chartData['blood_pressure_systolic'][] = $record['blood_pressure_systolic'];
            $chartData['sleep'][] = $record['sleep_hours'];
            $chartData['activity'][] = $record['activity_minutes'];
            $chartData['steps'][] = $record['steps_count'];
        }
        
        return $this->response->setJSON($chartData);
    }
}