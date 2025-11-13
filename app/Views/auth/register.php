<?= $this->include('templates/header') ?>

<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-8">
            <div class="mx-auto h-12 w-12 bg-blue-600 rounded-full flex items-center justify-center">
                <i class="fas fa-user-plus text-white text-xl"></i>
            </div>
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                Daftar AI Health Advisor
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Mulai perjalanan kesehatan Anda dengan panduan AI
            </p>
        </div>

        <form method="POST" action="/register" class="space-y-6 bg-white p-8 rounded-lg shadow-md">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Personal Information -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">
                        <i class="fas fa-user mr-2 text-blue-600"></i>Informasi Pribadi
                    </h3>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap *</label>
                    <input type="text" name="name" required 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Masukkan nama lengkap">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email *</label>
                    <input type="email" name="email" required 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="email@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                    <input type="date" name="birth_date" 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                    <select name="gender" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="male">Laki-laki</option>
                        <option value="female">Perempuan</option>
                    </select>
                </div>

                <!-- Health Information -->
                <div class="md:col-span-2 mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">
                        <i class="fas fa-heartbeat mr-2 text-blue-600"></i>Informasi Kesehatan
                    </h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tinggi Badan (cm)</label>
                    <input type="number" name="height" step="0.1" 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: 170">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Berat Awal (kg)</label>
                    <input type="number" name="initial_weight" step="0.1" 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: 65.5">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Target Berat (kg)</label>
                    <input type="number" name="target_weight" step="0.1" 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: 60">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Target Kesehatan</label>
                    <textarea name="health_goals" rows="3" 
                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: Menurunkan berat badan, meningkatkan kebugaran, memperbaiki pola tidur, dll..."></textarea>
                </div>

                <!-- Password -->
                <div class="md:col-span-2 mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">
                        <i class="fas fa-lock mr-2 text-blue-600"></i>Keamanan
                    </h3>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password *</label>
                    <input type="password" name="password" required minlength="6"
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Minimal 6 karakter">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Konfirmasi Password *</label>
                    <input type="password" name="password_confirm" required 
                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Ulangi password">
                </div>
            </div>

            <div class="flex items-center justify-between pt-6">
                <a href="/login" class="text-sm text-blue-600 hover:text-blue-500">
                    <i class="fas fa-arrow-left mr-1"></i>Kembali ke Login
                </a>
                
                <button type="submit" 
                        class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->include('templates/footer') ?>