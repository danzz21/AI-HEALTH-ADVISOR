<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class OpenAIConfig extends BaseConfig
{
    public $apiKey = '';
    public $baseURL = 'https://api.openai.com/v1';
    public $timeout = 30;
    public $model = 'gpt-3.5-turbo';
    
    public function __construct()
    {
        parent::__construct();
        $this->apiKey = $_ENV['OPENAI_API_KEY'] ?? '';
    }
}