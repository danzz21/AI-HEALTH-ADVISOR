<?= $this->include('templates/header') ?>

<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-history text-blue-600 mr-3"></i>
                Riwayat Kesehatan
            </h2>
            <div class="flex space-x-3">
                <a href="/health/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                    <i class="fas fa-plus mr-2"></i>Input Baru
                </a>
                <a href="/dashboard" class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>

        <?php if (empty($records)): ?>
            <div class="text-center py-12">
                <i class="fas fa-clipboard-list text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada data kesehatan</h3>
                <p class="text-gray-500 mb-6">Mulai dengan menginput data kesehatan pertama Anda</p>
                <a href="/health/create" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-plus mr-2"></i>Input Data Pertama
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Berat</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tek. Darah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Detak Jantung</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tidur</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitas</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mood</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Air</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($records as $record): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?= date('d M Y', strtotime($record['date'])) ?>
                                </div>
                                <div class="text-xs text-gray-500">
                                    <?= date('D', strtotime($record['date'])) ?>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php if ($record['weight']): ?>
                                    <span class="text-sm font-medium text-gray-900"><?= $record['weight'] ?> kg</span>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php if ($record['blood_pressure_systolic'] && $record['blood_pressure_diastolic']): ?>
                                    <span class="text-sm font-medium text-gray-900">
                                        <?= $record['blood_pressure_systolic'] ?>/<?= $record['blood_pressure_diastolic'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php if ($record['heart_rate']): ?>
                                    <span class="text-sm font-medium text-gray-900"><?= $record['heart_rate'] ?> BPM</span>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php if ($record['sleep_hours']): ?>
                                    <div class="flex items-center">
                                        <span class="text-sm font-medium text-gray-900 mr-2"><?= $record['sleep_hours'] ?>j</span>
                                        <?php if ($record['sleep_quality']): ?>
                                            <?php 
                                            $qualityIcons = [
                                                'poor' => '😢',
                                                'fair' => '😐',
                                                'good' => '😊',
                                                'excellent' => '😄'
                                            ];
                                            ?>
                                            <span class="text-sm"><?= $qualityIcons[$record['sleep_quality']] ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php if ($record['activity_minutes']): ?>
                                    <span class="text-sm font-medium text-gray-900"><?= $record['activity_minutes'] ?>m</span>
                                    <?php if ($record['steps_count']): ?>
                                        <div class="text-xs text-gray-500"><?= number_format($record['steps_count']) ?> langkah</div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php if ($record['mood']): ?>
                                    <?php 
                                    $moodIcons = [
                                        'very_poor' => ['icon' => '😢', 'color' => 'text-red-600'],
                                        'poor' => ['icon' => '😞', 'color' => 'text-orange-600'],
                                        'neutral' => ['icon' => '😐', 'color' => 'text-yellow-600'],
                                        'good' => ['icon' => '😊', 'color' => 'text-blue-600'],
                                        'excellent' => ['icon' => '😄', 'color' => 'text-green-600']
                                    ];
                                    $mood = $moodIcons[$record['mood']];
                                    ?>
                                    <span class="text-2xl <?= $mood['color'] ?>" title="<?= $record['mood'] ?>">
                                        <?= $mood['icon'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php if ($record['water_intake']): ?>
                                    <span class="text-sm font-medium text-gray-900"><?= $record['water_intake'] ?> ml</span>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Summary Stats -->
            <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4 pt-6 border-t">
                <?php
                $totalRecords = count($records);
                $recordsWithWeight = array_filter($records, function($r) { return $r['weight']; });
                $recordsWithBP = array_filter($records, function($r) { return $r['blood_pressure_systolic']; });
                $recordsWithSleep = array_filter($records, function($r) { return $r['sleep_hours']; });
                ?>
                
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="text-2xl font-bold text-blue-600"><?= $totalRecords ?></div>
                    <div class="text-sm text-blue-800">Total Pencatatan</div>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="text-2xl font-bold text-green-600"><?= count($recordsWithWeight) ?></div>
                    <div class="text-sm text-green-800">Data Berat</div>
                </div>
                <div class="text-center p-4 bg-purple-50 rounded-lg">
                    <div class="text-2xl font-bold text-purple-600"><?= count($recordsWithBP) ?></div>
                    <div class="text-sm text-purple-800">Data Tek. Darah</div>
                </div>
                <div class="text-center p-4 bg-orange-50 rounded-lg">
                    <div class="text-2xl font-bold text-orange-600"><?= count($recordsWithSleep) ?></div>
                    <div class="text-sm text-orange-800">Data Tidur</div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('templates/footer') ?>