<?= $this->include('templates/header') ?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-plus-circle text-blue-600 mr-3"></i>
                Input Data Kesehatan
            </h2>
            <a href="/dashboard" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
        
        <form method="POST" action="/health/create" class="space-y-6">
            <!-- Date Section -->
            <div class="bg-blue-50 p-4 rounded-lg">
                <label class="block text-sm font-medium text-blue-900 mb-2">
                    <i class="fas fa-calendar mr-2"></i>Tanggal Pencatatan
                </label>
                <input type="date" name="date" value="<?= date('Y-m-d') ?>" 
                       class="w-full md:w-64 px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                       required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Weight & Body Metrics -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">
                        <i class="fas fa-weight-scale text-blue-600 mr-2"></i>Metrik Tubuh
                    </h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Berat Badan (kg)</label>
                        <input type="number" step="0.1" name="weight" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 65.5">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tek. Darah (Sistolik)</label>
                            <input type="number" name="blood_pressure_systolic" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="120">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tek. Darah (Diastolik)</label>
                            <input type="number" name="blood_pressure_diastolic" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="80">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Detak Jantung (BPM)</label>
                        <input type="number" name="heart_rate" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 72">
                    </div>
                </div>

                <!-- Sleep & Activity -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">
                        <i class="fas fa-bed text-green-600 mr-2"></i>Tidur & Aktivitas
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Tidur</label>
                        <input type="number" step="0.1" name="sleep_hours" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 7.5">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kualitas Tidur</label>
                        <select name="sleep_quality" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Kualitas Tidur</option>
                            <option value="poor">😢 Buruk</option>
                            <option value="fair">😐 Cukup</option>
                            <option value="good">😊 Baik</option>
                            <option value="excellent">😄 Sangat Baik</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Aktivitas Fisik (menit)</label>
                        <input type="number" name="activity_minutes" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 30">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Langkah</label>
                        <input type="number" name="steps_count" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 8000">
                    </div>
                </div>

                <!-- Nutrition & Mood -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">
                        <i class="fas fa-apple-alt text-red-600 mr-2"></i>Nutrisi
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Asupan Makanan Hari Ini</label>
                        <textarea name="food_intake" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Deskripsikan apa yang kamu makan hari ini..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Asupan Air (ml)</label>
                        <input type="number" name="water_intake" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: 2000">
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">
                        <i class="fas fa-smile text-yellow-600 mr-2"></i>Kondisi & Catatan
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mood Hari Ini</label>
                        <select name="mood" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Mood</option>
                            <option value="very_poor">😢 Sangat Buruk</option>
                            <option value="poor">😞 Buruk</option>
                            <option value="neutral">😐 Biasa</option>
                            <option value="good">😊 Baik</option>
                            <option value="excellent">😄 Sangat Baik</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                        <textarea name="notes" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Catatan lain tentang kondisi kesehatan hari ini..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t">
                <a href="/dashboard" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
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
});
</script>

<?= $this->include('templates/footer') ?>