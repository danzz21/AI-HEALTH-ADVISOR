<?php

namespace App\Controllers;

use App\Models\HealthRecordModel;
use App\Models\UserModel;
use App\Models\AIAnalysisModel;

class AIAdvisor extends BaseController
{
    public function index()
    {
        // Manual auth check
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        $userId = session()->get('user_id');
        $aiModel = new AIAnalysisModel();
        
        $data = [
            'analysisHistory' => $aiModel->getAnalysisHistory($userId),
            'latestAnalysis' => $aiModel->getLatestAnalysis($userId)
        ];
        
        return view('ai_advisor/index', $data);
    }

    public function analyzeHealth()
    {
        // Manual auth check for API
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Unauthorized'
            ]);
        }
        
        try {
            $userId = session()->get('user_id');
            $healthModel = new HealthRecordModel();
            $userModel = new UserModel();
            $aiModel = new AIAnalysisModel();
            
            // Get user data
            $user = $userModel->find($userId);
            if (!$user) {
                throw new \Exception('User data not found');
            }
            
            $healthData = $healthModel->getUserHealthTrends($userId, '30 days');
            $healthScore = $healthModel->calculateHealthScore($userId);
            
            // Check if we have enough data
            if (empty($healthData)) {
                return $this->response->setJSON([
                    'success' => false,
                    'error' => 'Data kesehatan belum cukup. Input minimal 2-3 data kesehatan terlebih dahulu.'
                ]);
            }
            
            // Prepare analysis data
            $analysisData = $this->prepareAnalysisData($user, $healthData, $healthScore);
            
            // Get AI recommendations
            $aiRecommendations = $this->getAIRecommendations($analysisData);
            
            // Save analysis
            $saved = $aiModel->save([
                'user_id' => $userId,
                'analysis_type' => 'health_analysis',
                'health_score' => $healthScore,
                'risk_level' => $aiRecommendations['risk_level'] ?? 'low',
                'trends' => json_encode($aiRecommendations['trends']),
                'predictions' => json_encode($aiRecommendations['predictions']),
                'recommendations' => json_encode($aiRecommendations['recommendations'])
            ]);
            
            if (!$saved) {
                throw new \Exception('Failed to save analysis');
            }
            
            return $this->response->setJSON([
                'success' => true,
                'data' => $aiRecommendations,
                'health_score' => $healthScore,
                'message' => 'Analisis berhasil!'
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    private function prepareAnalysisData($user, $healthData, $healthScore)
    {
        $age = (new UserModel())->calculateAge($user['birth_date']);
        $currentWeight = !empty($healthData) ? end($healthData)['weight'] : $user['initial_weight'];
        $bmi = (new UserModel())->calculateBMI($currentWeight, $user['height']);
        
        // Calculate weekly averages
        $weeklyData = array_slice($healthData, -7); // Last 7 days
        $avgSleep = 0;
        $avgActivity = 0;
        $sleepCount = 0;
        $activityCount = 0;
        
        foreach ($weeklyData as $record) {
            if ($record['sleep_hours']) {
                $avgSleep += $record['sleep_hours'];
                $sleepCount++;
            }
            if ($record['activity_minutes']) {
                $avgActivity += $record['activity_minutes'];
                $activityCount++;
            }
        }
        
        $avgSleep = $sleepCount > 0 ? $avgSleep / $sleepCount : 0;
        $avgActivity = $activityCount > 0 ? $avgActivity / $activityCount : 0;
        
        return [
            'user' => [
                'name' => $user['name'],
                'age' => $age,
                'gender' => $user['gender'],
                'height' => $user['height'],
                'target_weight' => $user['target_weight'],
                'health_goals' => $user['health_goals']
            ],
            'current_stats' => [
                'weight' => $currentWeight,
                'bmi' => round($bmi, 1),
                'health_score' => $healthScore,
                'avg_sleep' => round($avgSleep, 1),
                'avg_activity' => round($avgActivity, 0)
            ],
            'trends' => $this->calculateTrends($healthData)
        ];
    }
    
    private function calculateTrends($healthData)
    {
        if (count($healthData) < 2) {
            return ['insufficient_data' => true];
        }
        
        $first = $healthData[0];
        $last = end($healthData);
        
        $trends = [];
        
        // Weight trend
        if ($first['weight'] && $last['weight']) {
            $weightChange = $last['weight'] - $first['weight'];
            if ($weightChange < -1) {
                $trends[] = "Berat badan turun " . abs($weightChange) . " kg dalam " . count($healthData) . " hari";
            } elseif ($weightChange > 1) {
                $trends[] = "Berat badan naik " . $weightChange . " kg dalam " . count($healthData) . " hari";
            } else {
                $trends[] = "Berat badan stabil";
            }
        }
        
        // Sleep trend
        if ($first['sleep_hours'] && $last['sleep_hours']) {
            $sleepChange = $last['sleep_hours'] - $first['sleep_hours'];
            if ($sleepChange > 0.5) {
                $trends[] = "Pola tidur membaik (+" . $sleepChange . " jam)";
            } elseif ($sleepChange < -0.5) {
                $trends[] = "Pola tidur menurun (" . $sleepChange . " jam)";
            }
        }
        
        // Activity trend
        if ($first['activity_minutes'] && $last['activity_minutes']) {
            $activityChange = $last['activity_minutes'] - $first['activity_minutes'];
            if ($activityChange > 10) {
                $trends[] = "Aktivitas fisik meningkat (+" . $activityChange . " menit)";
            } elseif ($activityChange < -10) {
                $trends[] = "Aktivitas fisik menurun (" . $activityChange . " menit)";
            }
        }
        
        return empty($trends) ? ['data_konsisten' => 'Tidak ada perubahan signifikan terdeteksi'] : $trends;
    }
    
    private function getAIRecommendations($data)
    {
        $riskLevel = 'low';
        $trends = [];
        $predictions = [];
        $recommendations = [];
        
        $bmi = $data['current_stats']['bmi'];
        $avgSleep = $data['current_stats']['avg_sleep'];
        $avgActivity = $data['current_stats']['avg_activity'];
        $healthScore = $data['current_stats']['health_score'];
        
        // BMI Analysis
        if ($bmi >= 30) {
            $riskLevel = 'high';
            $trends[] = "BMI menunjukkan kondisi obesitas";
            $recommendations[] = "Konsultasi dengan dokter untuk program penurunan berat badan";
            $recommendations[] = "Mulai dengan aktivitas fisik ringan 30 menit/hari";
            $recommendations[] = "Kurangi asupan kalori 500-750 kkal/hari";
        } elseif ($bmi >= 25) {
            $riskLevel = 'medium';
            $trends[] = "BMI menunjukkan kelebihan berat badan";
            $recommendations[] = "Targetkan penurunan 0.5-1 kg per minggu";
            $recommendations[] = "Tingkatkan aktivitas fisik menjadi 150 menit/minggu";
            $recommendations[] = "Perbanyak konsumsi serat dan protein";
        } elseif ($bmi < 18.5) {
            $riskLevel = 'medium';
            $trends[] = "BMI menunjukkan underweight";
            $recommendations[] = "Tingkatkan asupan kalori dengan makanan bergizi";
            $recommendations[] = "Konsultasi dengan ahli gizi";
            $recommendations[] = "Strength training untuk membangun massa otot";
        }
        
        // Sleep Analysis
        if ($avgSleep < 6) {
            $riskLevel = $riskLevel == 'low' ? 'medium' : $riskLevel;
            $trends[] = "Rata-rata tidur " . $avgSleep . " jam/hari (kurang dari rekomendasi)";
            $recommendations[] = "Targetkan tidur 7-9 jam setiap malam";
            $recommendations[] = "Hindari kafein setelah jam 3 sore";
            $recommendations[] = "Buat rutinitas tidur yang konsisten";
        } elseif ($avgSleep > 9) {
            $trends[] = "Rata-rata tidur " . $avgSleep . " jam/hari (lebih dari rekomendasi)";
            $recommendations[] = "Konsultasi dokter jika sering mengantuk berlebihan";
        }
        
        // Activity Analysis
        if ($avgActivity < 20) {
            $riskLevel = $riskLevel == 'low' ? 'medium' : $riskLevel;
            $trends[] = "Aktivitas fisik " . $avgActivity . " menit/hari (di bawah rekomendasi)";
            $recommendations[] = "Targetkan 30 menit aktivitas fisik per hari";
            $recommendations[] = "Coba jalan kaki 10.000 langkah/hari";
            $recommendations[] = "Gabungkan cardio dan strength training";
        }
        
        // Health Score based recommendations
        if ($healthScore >= 80) {
            $trends[] = "Skor kesehatan excellent!";
            $recommendations[] = "Pertahankan pola hidup sehat saat ini";
            $recommendations[] = "Terus monitor tekanan darah secara rutin";
        } elseif ($healthScore >= 60) {
            $trends[] = "Skor kesehatan baik, masih bisa ditingkatkan";
            $recommendations[] = "Fokus pada area yang perlu perbaikan";
            $recommendations[] = "Tingkatkan konsistensi input data";
        } else {
            $riskLevel = $riskLevel == 'low' ? 'medium' : $riskLevel;
            $trends[] = "Skor kesehatan perlu perhatian";
            $recommendations[] = "Konsultasi dengan profesional kesehatan";
            $recommendations[] = "Fokus pada improvement bertahap";
        }
        
        // Predictions based on trends
        if (isset($data['trends']['weight_trend']) && $data['trends']['weight_trend'] < -1) {
            $predictions[] = "Jika konsisten, dalam 1 bulan bisa turun " . abs($data['trends']['weight_trend'] * 4) . " kg";
        }
        
        if ($avgActivity > 0 && $avgActivity < 30) {
            $predictions[] = "Menambah 10 menit aktivitas/hari bisa meningkatkan kesehatan kardiovaskular";
        }
        
        // Ensure we have at least some recommendations
        if (empty($recommendations)) {
            $recommendations = [
                "Pertahankan pola hidup sehat saat ini",
                "Terus monitor kesehatan secara rutin",
                "Konsultasi dokter untuk check-up berkala"
            ];
        }
        
        // Limit recommendations to 5 items
        $recommendations = array_slice($recommendations, 0, 5);
        
        return [
            'risk_level' => $riskLevel,
            'trends' => $trends,
            'predictions' => $predictions,
            'recommendations' => $recommendations
        ];
    }
}