<?php

namespace App\Controllers;

use App\Models\ChatbotModel;
use App\Models\HealthRecordModel;
use App\Models\UserModel;

class Chatbot extends BaseController
{
    public function index()
    {
        // Manual auth check
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        $userId = session()->get('user_id');
        $chatbotModel = new ChatbotModel();
        
        $data = [
            'conversationHistory' => $chatbotModel->getConversationHistory($userId)
        ];
        
        return view('chatbot/index', $data);
    }

    public function sendMessage()
    {
        // Manual auth check for API
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'Unauthorized']);
        }
        
        $userId = session()->get('user_id');
        $userMessage = $this->request->getPost('message');
        
        if (empty($userMessage)) {
            return $this->response->setJSON(['error' => 'Pesan tidak boleh kosong']);
        }
        
        log_message('info', "Chatbot request: {$userMessage}");
        
        // Get AI response from APIs
        $aiResponse = $this->getAIResponseFromAPI($userId, $userMessage);
        
        // Save conversation
        $chatbotModel = new ChatbotModel();
        $chatbotModel->saveConversation($userId, $userMessage, $aiResponse);
        
        return $this->response->setJSON([
            'success' => true,
            'user_message' => $userMessage,
            'ai_response' => $aiResponse,
            'timestamp' => date('H:i')
        ]);
    }
    
    private function getAIResponseFromAPI($userId, $userMessage)
    {
        // Priority 1: Try Groq (Free & Fast)
        log_message('info', 'Attempting Groq API');
        $response = $this->callGroq($userId, $userMessage);
        if ($response !== null) {
            log_message('info', 'Groq response successful');
            return $response;
        }
        
        // Priority 2: Try Together AI (Free)
        log_message('info', 'Attempting Together AI API');
        $response = $this->callTogetherAI($userId, $userMessage);
        if ($response !== null) {
            log_message('info', 'Together AI response successful');
            return $response;
        }
        
        // Priority 3: Try Hugging Face (Free)
        log_message('info', 'Attempting Hugging Face API');
        $response = $this->callHuggingFace($userId, $userMessage);
        if ($response !== null) {
            log_message('info', 'Hugging Face response successful');
            return $response;
        }
        
        // Priority 4: Try DeepSeek
        log_message('warning', 'Free APIs failed, attempting DeepSeek');
        $response = $this->callDeepSeek($userId, $userMessage);
        if ($response !== null) {
            log_message('info', 'DeepSeek response successful');
            return $response;
        }
        
        // Priority 5: Try Gemini
        log_message('warning', 'DeepSeek failed, attempting Gemini');
        $response = $this->callGemini($userId, $userMessage);
        if ($response !== null) {
            log_message('info', 'Gemini response successful');
            return $response;
        }
        
        // Priority 6: Try OpenAI
        log_message('warning', 'Gemini failed, attempting OpenAI');
        $response = $this->callOpenAI($userId, $userMessage);
        if ($response !== null) {
            log_message('info', 'OpenAI response successful');
            return $response;
        }
        
        log_message('error', 'All APIs failed, using rule-based fallback');
        return $this->generateRuleBasedResponse($userId, $userMessage);
    }
    
    private function callGroq($userId, $userMessage)
    {
        $apiKey = env('GROQ_API_KEY');
        
        if (empty($apiKey) || strpos($apiKey, 'your-') !== false) {
            log_message('error', 'Groq API Key is missing or placeholder');
            return null;
        }
        
        try {
            $client = \Config\Services::curlrequest();
            
            $messages = [
                [
                    'role' => 'system',
                    'content' => "Anda adalah AI Health Advisor profesional. 
                    TUGAS: Berikan informasi kesehatan yang akurat, informatif, dan mudah dipahami.
                    BAHASA: Gunakan bahasa Indonesia yang natural dan ramah.
                    FOKUS: Berikan jawaban langsung dan detail untuk pertanyaan kesehatan.
                    BATASAN: Jangan berikan diagnosis medis, sarankan konsultasi dokter untuk masalah serius.
                    FORMAT: Gunakan penjelasan yang terstruktur dengan poin-poin jelas.
                    JANGAN hanya menyarankan konsultasi dokter tanpa memberikan informasi berguna."
                ],
                [
                    'role' => 'user', 
                    'content' => $userMessage
                ]
            ];
            
            log_message('debug', 'Sending request to Groq API');
            
            $response = $client->request('POST', 'https://api.groq.com/openai/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'llama3-8b-8192',
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 1024,
                    'stream' => false
                ],
                'timeout' => 25,
                'connect_timeout' => 10
            ]);
            
            $result = json_decode($response->getBody(), true);
            log_message('debug', 'Groq API Response received');
            
            if (isset($result['choices'][0]['message']['content'])) {
                $aiResponse = $this->cleanAIResponse($result['choices'][0]['message']['content']);
                log_message('info', 'Groq response successful - Length: ' . strlen($aiResponse));
                return $aiResponse;
            } else {
                log_message('error', 'Groq response format invalid: ' . json_encode($result));
                if (isset($result['error'])) {
                    log_message('error', 'Groq API Error: ' . $result['error']['message']);
                }
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Groq API Exception: ' . $e->getMessage());
        }
        
        return null;
    }
    
    private function callTogetherAI($userId, $userMessage)
    {
        $apiKey = env('TOGETHER_API_KEY');
        
        if (empty($apiKey) || strpos($apiKey, 'your-') !== false) {
            log_message('error', 'Together AI API Key is missing or placeholder');
            return null;
        }
        
        try {
            $client = \Config\Services::curlrequest();
            
            $messages = [
                [
                    'role' => 'system',
                    'content' => "Anda adalah AI Health Advisor. Berikan jawaban kesehatan yang informatif dalam bahasa Indonesia. Fokus pada informasi yang akurat dan mudah dipahami."
                ],
                [
                    'role' => 'user', 
                    'content' => $userMessage
                ]
            ];
            
            log_message('debug', 'Sending request to Together AI API');
            
            $response = $client->request('POST', 'https://api.together.xyz/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'meta-llama/Llama-3-70b-chat-hf',
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 800,
                    'stream' => false
                ],
                'timeout' => 25
            ]);
            
            $result = json_decode($response->getBody(), true);
            
            if (isset($result['choices'][0]['message']['content'])) {
                $aiResponse = $this->cleanAIResponse($result['choices'][0]['message']['content']);
                log_message('info', 'Together AI response successful');
                return $aiResponse;
            } else {
                log_message('error', 'Together AI response format invalid: ' . json_encode($result));
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Together AI API Exception: ' . $e->getMessage());
        }
        
        return null;
    }
    
    private function callHuggingFace($userId, $userMessage)
    {
        $apiKey = env('HUGGINGFACE_API_KEY');
        
        if (empty($apiKey) || strpos($apiKey, 'your-') !== false) {
            log_message('error', 'Hugging Face API Key is missing or placeholder');
            return null;
        }
        
        try {
            $client = \Config\Services::curlrequest();
            
            // Using a good medical-focused model
            $response = $client->request('POST', 'https://api-inference.huggingface.co/models/microsoft/DialoGPT-large', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'inputs' => "Pertanyaan kesehatan: " . $userMessage,
                    'parameters' => [
                        'max_length' => 300,
                        'temperature' => 0.7,
                        'do_sample' => true
                    ]
                ],
                'timeout' => 25
            ]);
            
            $result = json_decode($response->getBody(), true);
            
            if (isset($result[0]['generated_text'])) {
                $aiResponse = $this->cleanAIResponse($result[0]['generated_text']);
                log_message('info', 'Hugging Face response successful');
                return $aiResponse;
            } else {
                log_message('error', 'Hugging Face response format invalid: ' . json_encode($result));
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Hugging Face API Exception: ' . $e->getMessage());
        }
        
        return null;
    }
    
    private function callDeepSeek($userId, $userMessage)
    {
        $apiKey = env('DEEPSEEK_API_KEY');
        
        if (empty($apiKey) || strpos($apiKey, 'your-') !== false) {
            log_message('error', 'DeepSeek API Key is missing or placeholder');
            return null;
        }
        
        try {
            $client = \Config\Services::curlrequest();
            
            $messages = [
                [
                    'role' => 'system',
                    'content' => "Anda adalah AI Health Advisor profesional. Berikan informasi kesehatan yang akurat dalam bahasa Indonesia."
                ],
                [
                    'role' => 'user', 
                    'content' => $userMessage
                ]
            ];
            
            $response = $client->request('POST', 'https://api.deepseek.com/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'deepseek-chat',
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 2000,
                    'stream' => false
                ],
                'timeout' => 25
            ]);
            
            $result = json_decode($response->getBody(), true);
            
            if (isset($result['choices'][0]['message']['content'])) {
                return $this->cleanAIResponse($result['choices'][0]['message']['content']);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'DeepSeek API Exception: ' . $e->getMessage());
        }
        
        return null;
    }
    
    private function callGemini($userId, $userMessage)
    {
        $apiKey = env('GEMINI_API_KEY');
        
        if (empty($apiKey) || strpos($apiKey, 'your-') !== false) {
            log_message('error', 'Gemini API Key is missing or placeholder');
            return null;
        }
        
        try {
            $client = \Config\Services::curlrequest();
            
            $prompt = "Anda adalah AI Health Advisor. Jawab pertanyaan kesehatan berikut dengan informatif dan akurat dalam bahasa Indonesia:\n\n" . $userMessage;
            
            $response = $client->request('POST', "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key={$apiKey}", [
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => $prompt
                                ]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 500
                    ]
                ],
                'timeout' => 15
            ]);
            
            $result = json_decode($response->getBody(), true);
            
            if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                return $this->cleanAIResponse($result['candidates'][0]['content']['parts'][0]['text']);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Gemini API Exception: ' . $e->getMessage());
        }
        
        return null;
    }

    private function callOpenAI($userId, $userMessage)
    {
        $apiKey = env('OPENAI_API_KEY');
        
        if (empty($apiKey) || strpos($apiKey, 'your-') !== false) {
            return null;
        }
        
        try {
            $client = \Config\Services::curlrequest();
            
            $messages = [
                [
                    'role' => 'system',
                    'content' => "Kamu adalah AI Health Advisor profesional. Berikan jawaban kesehatan yang informatif, akurat, dan mudah dipahami. Gunakan bahasa Indonesia."
                ],
                [
                    'role' => 'user', 
                    'content' => $userMessage
                ]
            ];
            
            $response = $client->request('POST', 'https://api.openai.com/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 500
                ],
                'timeout' => 15
            ]);
            
            $result = json_decode($response->getBody(), true);
            
            if (isset($result['choices'][0]['message']['content'])) {
                return $this->cleanAIResponse($result['choices'][0]['message']['content']);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'OpenAI API Exception: ' . $e->getMessage());
        }
        
        return null;
    }
    
    private function getUserContext($userId)
    {
        $userModel = new UserModel();
        $healthModel = new HealthRecordModel();
        
        $user = $userModel->find($userId);
        
        if (!$user) {
            log_message('error', 'User not found for context: ' . $userId);
            return 'Pengguna tidak ditemukan';
        }
        
        $todayRecord = $healthModel->getTodayRecord($userId);
        $healthScore = $healthModel->calculateHealthScore($userId);
        
        $context = "Nama: " . ($user['name'] ?? 'Tidak diketahui');
        
        // Safely check height and weight
        $userHeight = $user['height'] ?? null;
        $todayWeight = $todayRecord['weight'] ?? null;
        
        if ($userHeight && $todayWeight) {
            $bmi = $userModel->calculateBMI($todayWeight, $userHeight);
            $context .= ", BMI: " . round($bmi, 1);
        }
        
        // Safely check health goals
        if (!empty($user['health_goals'])) {
            $context .= ", Target: " . $user['health_goals'];
        }
        
        $context .= ", Health Score: " . ($healthScore ?? 0) . "/100";
        
        log_message('debug', 'User context: ' . $context);
        return $context;
    }
    
    private function cleanAIResponse($response)
    {
        // Remove any potential harmful content and clean up response
        $response = trim($response);
        $response = strip_tags($response);
        
        // Ensure response is not empty
        if (empty($response)) {
            return "Maaf, saya tidak dapat memproses pertanyaan Anda saat ini. Silakan coba lagi atau konsultasi dengan profesional kesehatan.";
        }
        
        return $response;
    }
    
    private function generateRuleBasedResponse($userId, $userMessage)
    {
        $userMessage = strtolower(trim($userMessage));
        
        // Improved rule-based responses
        $responses = [
            // Greetings
            '/halo|hai|hello|hi|selamat|pagi|siang|sore|malam/' => 'Halo! 👋 Saya AI Health Advisor. Ada yang bisa saya bantu mengenai kesehatan Anda hari ini?',
            
            // Common health questions with better responses
            '/cara menurunkan berat badan|diet|turun berat/' => 'Untuk menurunkan berat badan secara sehat: 1) Defisit kalori 500 kkal/hari, 2) Olahraga 150 menit/minggu, 3) Perbanyak protein dan serat, 4) Minum air yang cukup, 5) Tidur 7-9 jam/hari.',
            
            '/tekanan darah tinggi|hipertensi/' => 'Tekanan darah tinggi bisa dikelola dengan: 1) Kurangi garam, 2) Olahraga teratur, 3) Jaga berat badan ideal, 4) Kelola stres, 5) Batasi alkohol, 6) Diet kaya buah/sayur.',
            
            '/cara tidur yang baik|insomnia|susah tidur/' => 'Tips tidur berkualitas: 1) Jadwal tidur konsisten, 2) Hindari kafein sore hari, 3) Ruangan gelap dan sejuk, 4) Hindari gadget 1 jam sebelum tidur, 5) Relaksasi sebelum tidur.',
            
            '/olahraga yang baik|fitness|workout/' => 'Rekomendasi olahraga: 1) Kardio 150 menit/minggu, 2) Strength training 2x/minggu, 3) Fleksibilitas exercises, 4) Sesuaikan dengan kondisi fisik.',
            
            '/makanan sehat|nutrisi|diet sehat/' => 'Pola makan sehat: 1) Banyak sayur dan buah, 2) Protein lean, 3) Whole grains, 4) Batasi gula dan processed food, 5) Minum 2L air/hari.',
            
            // Default response
            'default' => 'Terima kasih atas pertanyaannya! Untuk informasi kesehatan yang lebih detail dan personal, saya menyarankan konsultasi dengan dokter atau profesional kesehatan. Ada hal lain tentang gaya hidup sehat yang bisa saya bantu?'
        ];
        
        foreach ($responses as $pattern => $response) {
            if ($pattern !== 'default' && preg_match($pattern, $userMessage)) {
                return $response;
            }
        }
        
        return $responses['default'];
    }
    
    public function getConversationHistory()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'Unauthorized']);
        }
        
        $userId = session()->get('user_id');
        $chatbotModel = new ChatbotModel();
        
        $conversations = $chatbotModel->getConversationHistory($userId);
        
        return $this->response->setJSON([
            'success' => true,
            'conversations' => $conversations
        ]);
    }
}