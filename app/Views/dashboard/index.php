<?= $this->include('templates/header') ?>

<!-- Welcome Section -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Halo, <?= session()->get('user_name') ?>! 👋</h1>
    <p class="text-gray-600 mt-2">Selamat datang di dashboard kesehatan Anda</p>
</div>

<!-- Health Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Health Score Card -->
    <div class="bg-white rounded-xl shadow-lg p-6 text-center border-l-4 
        <?= $healthScore >= 80 ? 'border-green-500 health-score-excellent text-white' : 
           ($healthScore >= 60 ? 'border-blue-500 health-score-good text-white' : 
           ($healthScore >= 40 ? 'border-yellow-500 health-score-fair text-white' : 
           'border-red-500 health-score-poor text-white')) ?>">
        <div class="text-4xl font-bold mb-2"><?= $healthScore ?></div>
        <div class="text-lg font-semibold mb-1">Health Score</div>
        <div class="text-sm opacity-90">
            <?= $healthScore >= 80 ? 'Excellent!' : 
               ($healthScore >= 60 ? 'Good' : 
               ($healthScore >= 40 ? 'Fair' : 'Need Improvement')) ?>
        </div>
    </div>

    <!-- BMI Card -->
    <div class="bg-white rounded-xl shadow-lg p-6 text-center border-l-4 
        <?= $bmiColor == 'green' ? 'border-green-500' : 
           ($bmiColor == 'yellow' ? 'border-yellow-500' : 
           ($bmiColor == 'orange' ? 'border-orange-500' : 'border-red-500')) ?>">
        <div class="text-4xl font-bold text-gray-900 mb-2"><?= $bmi ?></div>
        <div class="text-lg font-semibold text-gray-700 mb-1">BMI</div>
        <div class="text-sm text-gray-600"><?= $bmiCategory ?></div>
    </div>

    <!-- Today's Status Card -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-calendar-day text-blue-600 mr-2"></i>
            Status Hari Ini
        </h3>
        <?php if ($todayRecord): ?>
            <div class="space-y-3">
                <?php if ($todayRecord['weight']): ?>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Berat Badan:</span>
                        <span class="font-semibold text-gray-900"><?= $todayRecord['weight'] ?> kg</span>
                    </div>
                <?php endif; ?>
                <?php if ($todayRecord['sleep_hours']): ?>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Tidur:</span>
                        <span class="font-semibold text-gray-900"><?= $todayRecord['sleep_hours'] ?> jam</span>
                    </div>
                <?php endif; ?>
                <?php if ($todayRecord['activity_minutes']): ?>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Aktivitas:</span>
                        <span class="font-semibold text-gray-900"><?= $todayRecord['activity_minutes'] ?> menit</span>
                    </div>
                <?php endif; ?>
                <?php if ($todayRecord['mood']): ?>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Mood:</span>
                        <span class="text-2xl">
                            <?php 
                            $moodIcons = [
                                'very_poor' => '😢',
                                'poor' => '😞', 
                                'neutral' => '😐',
                                'good' => '😊',
                                'excellent' => '😄'
                            ];
                            echo $moodIcons[$todayRecord['mood']];
                            ?>
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 mb-4">Belum ada data hari ini</p>
                <a href="/health/create" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-plus mr-2"></i>Input Data Hari Ini
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Weekly Summary Card -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-chart-line text-green-600 mr-2"></i>
            Rata-rata Mingguan
        </h3>
        <?php if ($weeklySummary && ($weeklySummary['avg_weight'] || $weeklySummary['avg_sleep'])): ?>
            <div class="space-y-3">
                <?php if ($weeklySummary['avg_weight']): ?>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Berat:</span>
                        <span class="font-semibold text-gray-900"><?= number_format($weeklySummary['avg_weight'], 1) ?> kg</span>
                    </div>
                <?php endif; ?>
                <?php if ($weeklySummary['avg_sleep']): ?>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Tidur:</span>
                        <span class="font-semibold text-gray-900"><?= number_format($weeklySummary['avg_sleep'], 1) ?> jam</span>
                    </div>
                <?php endif; ?>
                <?php if ($weeklySummary['avg_activity']): ?>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Aktivitas:</span>
                        <span class="font-semibold text-gray-900"><?= number_format($weeklySummary['avg_activity'], 0) ?> menit</span>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-500 text-center py-4">Data mingguan belum tersedia</p>
        <?php endif; ?>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-weight-scale text-blue-600 mr-2"></i>
            Trend Berat Badan (30 hari)
        </h3>
        <canvas id="weightChart" height="250"></canvas>
    </div>
    
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-bed text-green-600 mr-2"></i>
            Trend Jam Tidur (30 hari)
        </h3>
        <canvas id="sleepChart" height="250"></canvas>
    </div>
</div>

<!-- AI Recommendations & Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- AI Recommendations -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-robot text-purple-600 mr-2"></i>
            Rekomendasi AI Health Advisor
        </h3>
        
        <?php if ($latestAnalysis): ?>
            <?php 
            $trends = json_decode($latestAnalysis['trends'], true) ?? [];
            $recommendations = json_decode($latestAnalysis['recommendations'], true) ?? [];
            ?>
            
            <div class="space-y-4">
                <!-- Risk Level Badge -->
                <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    <?= $latestAnalysis['risk_level'] == 'low' ? 'bg-green-100 text-green-800' : 
                       ($latestAnalysis['risk_level'] == 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                    <i class="fas fa-<?= $latestAnalysis['risk_level'] == 'low' ? 'check' : 
                                      ($latestAnalysis['risk_level'] == 'medium' ? 'exclamation-triangle' : 'exclamation-circle') ?> mr-1"></i>
                    Risk Level: <?= strtoupper($latestAnalysis['risk_level']) ?>
                </div>

                <!-- Trends -->
                <?php if (!empty($trends)): ?>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Trend Terdeteksi:</h4>
                        <ul class="list-disc list-inside space-y-1 text-gray-700">
                            <?php foreach ($trends as $trend): ?>
                                <li><?= $trend ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Recommendations -->
                <?php if (!empty($recommendations)): ?>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Rekomendasi:</h4>
                        <ul class="space-y-2">
                            <?php foreach ($recommendations as $index => $recommendation): ?>
                                <li class="flex items-start">
                                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-1">
                                        <?= $index + 1 ?>
                                    </span>
                                    <span class="text-gray-700"><?= $recommendation ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8">
                <i class="fas fa-robot text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 mb-4">Belum ada analisis AI</p>
                <button onclick="analyzeHealth()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                    <i class="fas fa-magic mr-2"></i>Analisis Sekarang
                </button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Quick Actions -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="/health/create" class="bg-blue-600 text-white p-4 rounded-lg text-center hover:bg-blue-700 transition transform hover:scale-105">
                    <i class="fas fa-plus text-2xl mb-2"></i>
                    <div class="text-sm font-medium">Input Data</div>
                </a>
                <a href="/health/history" class="bg-green-600 text-white p-4 rounded-lg text-center hover:bg-green-700 transition transform hover:scale-105">
                    <i class="fas fa-history text-2xl mb-2"></i>
                    <div class="text-sm font-medium">Riwayat</div>
                </a>
                <a href="/ai-advisor" class="bg-purple-600 text-white p-4 rounded-lg text-center hover:bg-purple-700 transition transform hover:scale-105">
                    <i class="fas fa-robot text-2xl mb-2"></i>
                    <div class="text-sm font-medium">AI Advisor</div>
                </a>
                <a href="/chatbot" class="bg-red-600 text-white p-4 rounded-lg text-center hover:bg-red-700 transition transform hover:scale-105">
                    <i class="fas fa-comments text-2xl mb-2"></i>
                    <div class="text-sm font-medium">Chatbot</div>
                </a>
            </div>
        </div>

        <!-- Health Tips -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                Health Tips
            </h3>
            <div class="space-y-3 text-sm text-gray-600">
                <div class="flex items-start">
                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                    <span>Minum 8 gelas air per hari</span>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                    <span>Tidur 7-9 jam setiap malam</span>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                    <span>Olahraga 30 menit per hari</span>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                    <span>Makan sayur dan buah setiap hari</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Load chart data
fetch('/dashboard/chart-data')
    .then(response => response.json())
    .then(data => {
        // Filter out null values for charts
        const validData = {
            dates: data.dates,
            weight: data.weight.map(val => val || null),
            sleep: data.sleep.map(val => val || null),
            activity: data.activity.map(val => val || null)
        };

        // Weight Chart
        if (validData.weight.some(val => val !== null)) {
            new Chart(document.getElementById('weightChart'), {
                type: 'line',
                data: {
                    labels: validData.dates,
                    datasets: [{
                        label: 'Berat Badan (kg)',
                        data: validData.weight,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: 'rgb(59, 130, 246)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        } else {
            document.getElementById('weightChart').parentElement.innerHTML = 
                '<div class="text-center py-8 text-gray-500"><i class="fas fa-chart-line text-4xl mb-3"></i><p>Data berat badan belum tersedia</p></div>';
        }

        // Sleep Chart
        if (validData.sleep.some(val => val !== null)) {
            new Chart(document.getElementById('sleepChart'), {
                type: 'line',
                data: {
                    labels: validData.dates,
                    datasets: [{
                        label: 'Jam Tidur',
                        data: validData.sleep,
                        borderColor: 'rgb(16, 185, 129)',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: 'rgb(16, 185, 129)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            },
                            max: 12
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        } else {
            document.getElementById('sleepChart').parentElement.innerHTML = 
                '<div class="text-center py-8 text-gray-500"><i class="fas fa-bed text-4xl mb-3"></i><p>Data tidur belum tersedia</p></div>';
        }
    })
    .catch(error => {
        console.log('Error loading chart data:', error);
        document.querySelectorAll('canvas').forEach(canvas => {
            canvas.parentElement.innerHTML = 
                '<div class="text-center py-8 text-gray-500"><i class="fas fa-exclamation-triangle text-4xl mb-3"></i><p>Gagal memuat data chart</p></div>';
        });
    });

// AI Analysis function
function analyzeHealth() {
    const button = event.target;
    const originalText = button.innerHTML;
    
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menganalisis...';
    
    fetch('/ai-advisor/analyze', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Reload to show new analysis
        } else {
            alert('Gagal melakukan analisis');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menganalisis');
        button.disabled = false;
        button.innerHTML = originalText;
    });
}
</script>

<?= $this->include('templates/footer') ?>