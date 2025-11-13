<?php

namespace App\Controllers;

class Debug extends BaseController
{
    public function logs()
    {
        $logFile = WRITEPATH . 'logs/log-' . date('Y-m-d') . '.log';
        
        if (file_exists($logFile)) {
            echo "<h1>🔍 Application Logs</h1>";
            echo "<pre style='background: #000; color: #0f0; padding: 10px; max-height: 500px; overflow: auto;'>";
            echo htmlspecialchars(file_get_contents($logFile));
            echo "</pre>";
        } else {
            echo "Log file not found: " . $logFile;
        }
    }
    
    public function test()
    {
        echo "<h1>🧪 Manual API Test</h1>";
        
        // Test Gemini manually
        $apiKey = 'AIzaSyD6hFxwp1IvqRG6njHTvPfzmaD3X7VcVc8';
        
        echo "<h2>Testing Gemini API...</h2>";
        
        try {
            $client = \Config\Services::curlrequest();
            
            $response = $client->request('POST', "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key={$apiKey}", [
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => 'Jawab dengan singkat: Apa gejala diabetes tipe 2?'
                                ]
                            ]
                        ]
                    ]
                ],
                'timeout' => 10
            ]);
            
            $result = json_decode($response->getBody(), true);
            echo "<h3>✅ Response:</h3>";
            echo "<pre>" . print_r($result, true) . "</pre>";
            
        } catch (\Exception $e) {
            echo "<h3>❌ Error:</h3>";
            echo $e->getMessage();
        }
    }
}