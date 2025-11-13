<?php

namespace App\Controllers;

class Testallapis extends BaseController
{
    public function index()
    {
        echo "<h1>🧪 Test All AI APIs</h1>";
        
        echo "<h2>1. Environment Check</h2>";
        $this->checkEnvironment();
        
        echo "<h2>2. Test Groq API</h2>";
        $this->testGroq();
        
        echo "<h2>3. Test Together AI</h2>";
        $this->testTogetherAI();
        
        echo "<h2>4. Test Hugging Face</h2>";
        $this->testHuggingFace();
    }
    
    private function checkEnvironment()
    {
        $apis = [
            'GROQ_API_KEY' => env('GROQ_API_KEY'),
            'TOGETHER_API_KEY' => env('TOGETHER_API_KEY'),
            'HUGGINGFACE_API_KEY' => env('HUGGINGFACE_API_KEY'),
            'DEEPSEEK_API_KEY' => env('DEEPSEEK_API_KEY'),
            'OPENAI_API_KEY' => env('OPENAI_API_KEY'),
            'GEMINI_API_KEY' => env('GEMINI_API_KEY'),
        ];
        
        foreach ($apis as $name => $key) {
            $status = $key && !strpos($key, 'your-') ? '✅ EXISTS' : '❌ MISSING';
            echo "{$name}: {$status}<br>";
        }
    }
    
    private function testGroq()
    {
        $apiKey = env('GROQ_API_KEY');
        
        if (empty($apiKey) || strpos($apiKey, 'your-') !== false) {
            echo "❌ Get FREE key: https://console.groq.com/keys<br>";
            return;
        }
        
        try {
            $client = \Config\Services::curlrequest();
            
            $response = $client->request('POST', 'https://api.groq.com/openai/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'llama3-8b-8192',
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => 'Jawab singkat: Apa 3 gejala diabetes tipe 2?'
                        ]
                    ],
                    'max_tokens' => 150
                ],
                'timeout' => 15
            ]);
            
            $result = json_decode($response->getBody(), true);
            
            if (isset($result['choices'][0]['message']['content'])) {
                echo "✅ CONNECTED!<br>";
                echo "Response: " . $result['choices'][0]['message']['content'] . "<br>";
            } else {
                echo "❌ Error: " . json_encode($result) . "<br>";
            }
            
        } catch (\Exception $e) {
            echo "❌ Exception: " . $e->getMessage() . "<br>";
        }
    }
    
    private function testTogetherAI()
    {
        $apiKey = env('TOGETHER_API_KEY');
        
        if (empty($apiKey) || strpos($apiKey, 'your-') !== false) {
            echo "❌ Get FREE key: https://api.together.xyz/settings/api-keys<br>";
            return;
        }
        
        // Similar test structure...
        echo "ℹ️ Test structure similar to Groq<br>";
    }
    
    private function testHuggingFace()
    {
        $apiKey = env('HUGGINGFACE_API_KEY');
        
        if (empty($apiKey) || strpos($apiKey, 'your-') !== false) {
            echo "❌ Get FREE key: https://huggingface.co/settings/tokens<br>";
            return;
        }
        
        // Similar test structure...
        echo "ℹ️ Test structure similar to Groq<br>";
    }
}