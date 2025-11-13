<?= $this->include('templates/header') ?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-plus-circle text-blue-600 mr-3"></i>
                Input Data Kesehatan
            </h2>
            <a href="/dashboard" class="text-gray-500 hover:text-gray-700 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
            </a>
        </div>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                    <span class="text-red-800 font-semibold">Perbaiki error berikut:</span>
                </div>
                <ul class="list-disc list-inside mt-2 text-red-700">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="/health/create" class="space-y-6">
            <?= csrf_field() ?>
            <!-- Date Section -->
            <div class="bg-blue-50 p-4 rounded-lg">
                <label class="block text-sm font-medium text-blue-900 mb-2 flex items-center">
                    <i class="fas fa-calendar mr-2"></i>Tanggal Pencatatan
                </label>
                <input type="date" name="date" value="<?= date('Y-m-d') ?>" 
                       class="w-full md:w-64 px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                       required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Weight & Body Metrics -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 flex items-center">
                        <i class="fas fa-weight-scale text-blue-600 mr-2"></i>Metrik Tubuh
                    </h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Berat Badan (kg)</label>
                        <input type="number" step="0.1" name="weight" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 65.5"
                               value="<?= old('weight') ?>">
                        <p class="text-xs text-gray-500 mt-1">Isi berat badan dalam kilogram</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tek. Darah (Sistolik)</label>
                            <input type="number" name="blood_pressure_systolic" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="120"
                                   value="<?= old('blood_pressure_systolic') ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tek. Darah (Diastolik)</label>
                            <input type="number" name="blood_pressure_diastolic" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="80"
                                   value="<?= old('blood_pressure_diastolic') ?>">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Detak Jantung (BPM)</label>
                        <input type="number" name="heart_rate" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 72"
                               value="<?= old('heart_rate') ?>">
                        <p class="text-xs text-gray-500 mt-1">Detak jantung per menit</p>
                    </div>
                </div>

                <!-- Sleep & Activity -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 flex items-center">
                        <i class="fas fa-bed text-green-600 mr-2"></i>Tidur & Aktivitas
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Tidur</label>
                        <input type="number" step="0.1" name="sleep_hours" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 7.5"
                               value="<?= old('sleep_hours') ?>">
                        <p class="text-xs text-gray-500 mt-1">Total jam tidur dalam 24 jam</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kualitas Tidur</label>
                        <select name="sleep_quality" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Kualitas Tidur</option>
                            <option value="poor" <?= old('sleep_quality') == 'poor' ? 'selected' : '' ?>>😢 Buruk</option>
                            <option value="fair" <?= old('sleep_quality') == 'fair' ? 'selected' : '' ?>>😐 Cukup</option>
                            <option value="good" <?= old('sleep_quality') == 'good' ? 'selected' : '' ?>>😊 Baik</option>
                            <option value="excellent" <?= old('sleep_quality') == 'excellent' ? 'selected' : '' ?>>😄 Sangat Baik</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Aktivitas Fisik (menit)</label>
                        <input type="number" name="activity_minutes" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 30"
                               value="<?= old('activity_minutes') ?>">
                        <p class="text-xs text-gray-500 mt-1">Durasi aktivitas fisik sedang-berat</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Langkah</label>
                        <input type="number" name="steps_count" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 8000"
                               value="<?= old('steps_count') ?>">
                    </div>
                </div>

                <!-- Nutrition & Mood -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 flex items-center">
                        <i class="fas fa-apple-alt text-red-600 mr-2"></i>Nutrisi
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Asupan Makanan Hari Ini</label>
                        <textarea name="food_intake" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Deskripsikan apa yang kamu makan hari ini..."><?= old('food_intake') ?></textarea>
                        <p class="text-xs text-gray-500 mt-1">Contoh: Sarapan oatmeal, makan siang nasi + ayam + sayur, dst.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Asupan Air (ml)</label>
                        <input type="number" name="water_intake" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 2000"
                               value="<?= old('water_intake') ?>">
                        <p class="text-xs text-gray-500 mt-1">Total air mineral yang diminum</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 flex items-center">
                        <i class="fas fa-smile text-yellow-600 mr-2"></i>Kondisi & Catatan
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mood Hari Ini</label>
                        <select name="mood" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Mood</option>
                            <option value="very_poor" <?= old('mood') == 'very_poor' ? 'selected' : '' ?>>😢 Sangat Buruk</option>
                            <option value="poor" <?= old('mood') == 'poor' ? 'selected' : '' ?>>😞 Buruk</option>
                            <option value="neutral" <?= old('mood') == 'neutral' ? 'selected' : '' ?>>😐 Biasa</option>
                            <option value="good" <?= old('mood') == 'good' ? 'selected' : '' ?>>😊 Baik</option>
                            <option value="excellent" <?= old('mood') == 'excellent' ? 'selected' : '' ?>>😄 Sangat Baik</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                        <textarea name="notes" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Catatan lain tentang kondisi kesehatan hari ini..."><?= old('notes') ?></textarea>
                        <p class="text-xs text-gray-500 mt-1">Gejala, keluhan, atau pencapaian kesehatan</p>
                    </div>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h4 class="font-semibold text-yellow-800 mb-2 flex items-center">
                    <i class="fas fa-lightbulb text-yellow-600 mr-2"></i>
                    Tips Pengisian
                </h4>
                <ul class="text-sm text-yellow-700 space-y-1">
                    <li>• Isi data yang tersedia, tidak perlu semua field</li>
                    <li>• Data berat dan tekanan darah membantu analisis paling akurat</li>
                    <li>• Konsisten input data setiap hari untuk trend yang bermakna</li>
                    <li>• Gunakan catatan untuk menandai hari spesifik (sakit, olahraga intensif, dll)</li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t">
                <a href="/dashboard" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition flex items-center">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition flex items-center">
                    <i class="fas fa-save mr-2"></i>Simpan Data Kesehatan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Set default time to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.querySelector('input[name="date"]').value = today;
    
    // Add input validation
    const numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });
});
</script>

<?= $this->include('templates/footer') ?>