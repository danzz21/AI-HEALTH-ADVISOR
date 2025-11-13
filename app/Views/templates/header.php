<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Health Advisor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .health-score-excellent { background: linear-gradient(135deg, #10b981, #059669); }
        .health-score-good { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .health-score-fair { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .health-score-poor { background: linear-gradient(135deg, #ef4444, #dc2626); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-heartbeat text-2xl"></i>
                    <span class="text-xl font-bold">AI Health Advisor</span>
                </div>
                
                <?php if (session()->get('logged_in')): ?>
                <div class="flex items-center space-x-4">
                    <span class="hidden md:inline">Halo, <?= session()->get('user_name') ?></span>
                    <a href="/dashboard" class="hover:text-blue-200 <?= current_url() == base_url('/dashboard') ? 'text-blue-200 font-semibold' : '' ?>">
                        <i class="fas fa-home mr-1"></i><span class="hidden md:inline">Dashboard</span>
                    </a>
                    <a href="/health/create" class="hover:text-blue-200 <?= current_url() == base_url('/health/create') ? 'text-blue-200 font-semibold' : '' ?>">
                        <i class="fas fa-plus mr-1"></i><span class="hidden md:inline">Input Data</span>
                    </a>
                    <a href="/ai-advisor" class="hover:text-blue-200 <?= current_url() == base_url('/ai-advisor') ? 'text-blue-200 font-semibold' : '' ?>">
                        <i class="fas fa-robot mr-1"></i><span class="hidden md:inline">AI Advisor</span>
                    </a>
                    <a href="/chatbot" class="hover:text-blue-200 <?= current_url() == base_url('/chatbot') ? 'text-blue-200 font-semibold' : '' ?>">
                        <i class="fas fa-comments mr-1"></i><span class="hidden md:inline">Chatbot</span>
                    </a>
                    <a href="/profile" class="hover:text-blue-200 <?= current_url() == base_url('/profile') ? 'text-blue-200 font-semibold' : '' ?>">
                        <i class="fas fa-user mr-1"></i><span class="hidden md:inline">Profile</span>
                    </a>
                    <a href="/logout" class="hover:text-blue-200">
                        <i class="fas fa-sign-out-alt mr-1"></i><span class="hidden md:inline">Logout</span>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 flex justify-between items-center">
                <div>
                    <i class="fas fa-check-circle mr-2"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 flex justify-between items-center">
                <div>
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
                <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <div class="font-semibold mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Terdapat kesalahan:
                </div>
                <ul class="list-disc list-inside">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>