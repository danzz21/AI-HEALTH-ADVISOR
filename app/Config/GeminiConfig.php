<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class GeminiConfig extends BaseConfig
{
    public $apiKey = '';
    public $baseURL = 'https://generativelanguage.googleapis.com/v1beta';
    public $timeout = 30;
    public $model = 'gemini-pro';
    
    public function __construct()
    {
        parent::__construct();
        $this->apiKey = $_ENV['GEMINI_API_KEY'] ?? '';
    }
}