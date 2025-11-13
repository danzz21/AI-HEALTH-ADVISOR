<?= $this->include('templates/header') ?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Profile Header -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-8 text-white">
            <div class="flex items-center space-x-6">
                <div class="w-24 h-24 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-3xl text-white"></i>
                </div>
                <div class="flex-1">
                    <h1 class="text-3xl font-bold"><?= $user['name'] ?></h1>
                    <p class="text-blue-100 mt-1"><?= $user['email'] ?></p>
                    <p class="text-blue-100 mt-2">
                        Member sejak <?= date('M Y', strtotime($user['created_at'])) ?>
                    </p>
                </div>
                <div class="text-right">
                    <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 rounded-full">
                        <i class="fas fa-heartbeat mr-2"></i>
                        <span>Health Enthusiast</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Content -->
        <div class="p-8">
            <form method="POST" action="/profile/update" class="space-y-8">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Personal Information -->
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-900 border-b pb-2">
                            <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                            Informasi Pribadi
                        </h3>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                            <input type="text" name="name" value="<?= $user['name'] ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Masukkan nama lengkap">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" name="email" value="<?= $user['email'] ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="email@example.com">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                            <input type="date" name="birth_date" value="<?= $user['birth_date'] ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                            <select name="gender" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="male" <?= $user['gender'] == 'male' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="female" <?= $user['gender'] == 'female' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <!-- Health Information -->
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-900 border-b pb-2">
                            <i class="fas fa-heartbeat text-red-600 mr-2"></i>
                            Informasi Kesehatan
                        </h3>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tinggi Badan (cm)</label>
                            <input type="number" step="0.1" name="height" value="<?= $user['height'] ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Contoh: 170">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Target Berat Badan (kg)</label>
                            <input type="number" step="0.1" name="target_weight" value="<?= $user['target_weight'] ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Contoh: 60">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Target Kesehatan</label>
                            <textarea name="health_goals" rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Tuliskan target kesehatan Anda..."><?= $user['health_goals'] ?></textarea>
                        </div>
                    </div>

                    <!-- Password Change -->
                    <div class="md:col-span-2 space-y-6">
                        <h3 class="text-xl font-semibold text-gray-900 border-b pb-2">
                            <i class="fas fa-lock text-green-600 mr-2"></i>
                            Keamanan Akun
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                <input type="password" name="password"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Kosongkan jika tidak ingin mengubah">
                                <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                                <input type="password" name="password_confirm"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Konfirmasi password baru">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="/dashboard" 
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>

            <!-- Account Stats -->
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 pt-8 border-t">
                <div class="text-center p-6 bg-blue-50 rounded-xl">
                    <div class="text-2xl font-bold text-blue-600">
                        <?= $user['height'] ? $user['height'] . ' cm' : '-' ?>
                    </div>
                    <div class="text-sm text-blue-800 mt-1">Tinggi Badan</div>
                </div>
                <div class="text-center p-6 bg-green-50 rounded-xl">
                    <div class="text-2xl font-bold text-green-600">
                        <?= $user['initial_weight'] ? $user['initial_weight'] . ' kg' : '-' ?>
                    </div>
                    <div class="text-sm text-green-800 mt-1">Berat Awal</div>
                </div>
                <div class="text-center p-6 bg-purple-50 rounded-xl">
                    <div class="text-2xl font-bold text-purple-600">
                        <?= $user['target_weight'] ? $user['target_weight'] . ' kg' : '-' ?>
                    </div>
                    <div class="text-sm text-purple-800 mt-1">Target Berat</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    form.addEventListener('submit', function(e) {
        const password = form.querySelector('input[name="password"]').value;
        const passwordConfirm = form.querySelector('input[name="password_confirm"]').value;
        
        if (password && password !== passwordConfirm) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak cocok!');
            return false;
        }
        
        if (password && password.length < 6) {
            e.preventDefault();
            alert('Password minimal 6 karakter!');
            return false;
        }
    });
});
</script>

<?= $this->include('templates/footer') ?>