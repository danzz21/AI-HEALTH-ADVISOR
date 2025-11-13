<?= $this->include('templates/header') ?>

<div class="max-w-6xl mx-auto">
    <!-- Header Section -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-purple-100 rounded-full mb-4">
            <i class="fas fa-robot text-purple-600 text-2xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">AI Health Advisor</h1>
        <p class="text-gray-600 mt-2">Analisis kesehatan cerdas dengan teknologi AI</p>
    </div>

    <!-- Analysis Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Main Analysis Card -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Analisis Kesehatan Terkini</h2>
                <button onclick="analyzeHealth()" 
                        class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition flex items-center">
                    <i class="fas fa-magic mr-2"></i>Analisis Sekarang
                </button>
            </div>

            <?php if ($latestAnalysis): ?>
                <?php 
                $trends = json_decode($latestAnalysis['trends'], true) ?? [];
                $predictions = json_decode($latestAnalysis['predictions'], true) ?? [];
                $recommendations = json_decode($latestAnalysis['recommendations'], true) ?? [];
                ?>
                
                <div class="space-y-6">
                    <!-- Risk Level -->
                    <div class="flex items-center justify-between p-4 rounded-lg 
                        <?= $latestAnalysis['risk_level'] == 'low' ? 'bg-green-50 border border-green-200' : 
                           ($latestAnalysis['risk_level'] == 'medium' ? 'bg-yellow-50 border border-yellow-200' : 'bg-red-50 border border-red-200') ?>">
                        <div class="flex items-center">
                            <i class="fas fa-<?= $latestAnalysis['risk_level'] == 'low' ? 'check-circle text-green-600' : 
                                              ($latestAnalysis['risk_level'] == 'medium' ? 'exclamation-triangle text-yellow-600' : 'exclamation-circle text-red-600') ?> text-xl mr-3"></i>
                            <div>
                                <div class="font-semibold text-gray-900">Tingkat Risiko Kesehatan</div>
                                <div class="text-sm text-gray-600">Berdasarkan data 30 hari terakhir</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold 
                                <?= $latestAnalysis['risk_level'] == 'low' ? 'text-green-600' : 
                                   ($latestAnalysis['risk_level'] == 'medium' ? 'text-yellow-600' : 'text-red-600') ?>">
                                <?= strtoupper($latestAnalysis['risk_level']) ?>
                            </div>
                            <div class="text-sm text-gray-600">Health Score: <?= $latestAnalysis['health_score'] ?>/100</div>
                        </div>
                    </div>

                    <!-- Trends -->
                    <?php if (!empty($trends)): ?>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-chart-line text-blue-600 mr-2"></i>
                                Trend yang Terdeteksi
                            </h3>
                            <div class="grid gap-3">
                                <?php foreach ($trends as $trend): ?>
                                    <div class="flex items-start p-3 bg-blue-50 rounded-lg">
                                        <i class="fas fa-arrow-trend-up text-blue-600 mt-1 mr-3"></i>
                                        <span class="text-gray-700"><?= $trend ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Predictions -->
                    <?php if (!empty($predictions)): ?>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-crystal-ball text-purple-600 mr-2"></i>
                                Prediksi
                            </h3>
                            <div class="grid gap-3">
                                <?php foreach ($predictions as $prediction): ?>
                                    <div class="flex items-start p-3 bg-purple-50 rounded-lg">
                                        <i class="fas fa-lightbulb text-purple-600 mt-1 mr-3"></i>
                                        <span class="text-gray-700"><?= $prediction ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Recommendations -->
                    <?php if (!empty($recommendations)): ?>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-list-check text-green-600 mr-2"></i>
                                Rekomendasi Tindakan
                            </h3>
                            <div class="space-y-3">
                                <?php foreach ($recommendations as $index => $recommendation): ?>
                                    <div class="flex items-start p-4 bg-white border border-green-200 rounded-lg shadow-sm">
                                        <span class="flex-shrink-0 w-6 h-6 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-sm font-bold mr-4 mt-1">
                                            <?= $index + 1 ?>
                                        </span>
                                        <div class="flex-1">
                                            <p class="text-gray-800"><?= $recommendation ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <i class="fas fa-robot text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada analisis AI</h3>
                    <p class="text-gray-500 mb-6">Lakukan analisis pertama untuk mendapatkan rekomendasi kesehatan personal</p>
                    <button onclick="analyzeHealth()" 
                            class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition inline-flex items-center">
                        <i class="fas fa-magic mr-2"></i>Mulai Analisis AI
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Analysis History -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-history text-gray-600 mr-2"></i>
                    Riwayat Analisis
                </h3>
                <div class="space-y-3">
                    <?php if (!empty($analysisHistory)): ?>
                        <?php foreach ($analysisHistory as $analysis): ?>
                            <div class="p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex justify-between items-start mb-1">
                                    <span class="text-sm font-medium text-gray-900">
                                        <?= date('d M Y', strtotime($analysis['created_at'])) ?>
                                    </span>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        <?= $analysis['risk_level'] == 'low' ? 'bg-green-100 text-green-800' : 
                                           ($analysis['risk_level'] == 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                                        <?= strtoupper($analysis['risk_level']) ?>
                                    </span>
                                </div>
                                <div class="text-xs text-gray-500">
                                    Score: <?= $analysis['health_score'] ?>/100
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-4">Belum ada riwayat analisis</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Health Tips -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                    Tips Kesehatan AI
                </h3>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                        <span>Input data kesehatan secara konsisten untuk analisis yang lebih akurat</span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                        <span>Lakukan analisis mingguan untuk memantau progress</span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                        <span>Ikuti rekomendasi yang diberikan secara bertahap</span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                        <span>Konsultasi dengan dokter untuk kondisi kesehatan spesifik</span>
                    </div>
                </div>
            </div>

            <!-- Data Requirements -->
            <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                <h3 class="text-lg font-semibold text-blue-900 mb-3 flex items-center">
                    <i class="fas fa-database text-blue-600 mr-2"></i>
                    Data yang Diperlukan
                </h3>
                <div class="space-y-2 text-sm text-blue-800">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-blue-600 mr-2"></i>
                        <span>Data berat badan 7-30 hari terakhir</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-blue-600 mr-2"></i>
                        <span>Pola tidur dan aktivitas</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-blue-600 mr-2"></i>
                        <span>Tekanan darah dan detak jantung</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-blue-600 mr-2"></i>
                        <span>Data mood dan asupan makanan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CSRF Token Hidden Field -->
    <?= csrf_field() ?>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-8 max-w-md text-center">
            <i class="fas fa-robot text-4xl text-purple-600 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">AI Sedang Menganalisis</h3>
            <p class="text-gray-600 mb-4">Tunggu sebentar, data kesehatan Anda sedang diproses...</p>
            <div class="flex justify-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
            </div>
        </div>
    </div>
</div>

<script>
function analyzeHealth() {
    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.remove('hidden');

    // Get CSRF token
    const csrfToken = document.querySelector('input[name="<?= csrf_token() ?>"]').value;

    fetch('/ai-advisor/analyze', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({})
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        overlay.classList.add('hidden');
        
        if (data.success) {
            // Show success message and reload
            showNotification('Analisis berhasil! Data telah diperbarui.', 'success');
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            showNotification('Gagal melakukan analisis: ' + (data.error || 'Coba lagi.'), 'error');
        }
    })
    .catch(error => {
        overlay.classList.add('hidden');
        console.error('Error:', error);
        showNotification('Terjadi kesalahan saat menganalisis: ' + error.message, 'error');
    });
}

function showNotification(message, type) {
    // Remove existing notifications
    document.querySelectorAll('.custom-notification').forEach(notif => notif.remove());

    const notification = document.createElement('div');
    notification.className = `custom-notification fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Add event listener for Enter key in any input field
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const activeElement = document.activeElement;
        if (activeElement.tagName === 'INPUT' || activeElement.tagName === 'TEXTAREA') {
            e.preventDefault();
        }
    }
});
</script>

<?= $this->include('templates/footer') ?>