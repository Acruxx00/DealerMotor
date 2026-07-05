<?= $this->include('templates/view_defaults') ?>

<?php
// =============================================
// Default variabel spesifik dashboard
// =============================================
date_default_timezone_set('Asia/Jakarta');
$ownerData    = $ownerData ?? [];
$adminData    = $adminData ?? [];
$gudangData   = $gudangData ?? [];
$customerData = $customerData ?? [];
$error_message = $error_message ?? '';
$level        = $level ?? 3;
$nama         = $nama ?? '';
$levelLabel   = $levelLabel ?? 'User';

// Sapaan berdasarkan jam
$hour   = (int) date('H');
$sapaan = $hour >= 5 && $hour < 11 ? 'Selamat pagi'
    : ($hour >= 11 && $hour < 15 ? 'Selamat siang'
        : ($hour >= 15 && $hour < 18 ? 'Selamat sore' : 'Selamat malam'));

// Helper render badge status (inline agar IDE tidak error)
if (!function_exists('_badgeStatus')) {
    function _badgeStatus(string $status): string
    {
        $map = [
            'menunggu_pembayaran' => ['label' => 'Menunggu Bayar',    'bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'],
            'pembayaran_valid'    => ['label' => 'Pembayaran Valid',   'bg' => 'bg-blue-100',   'text' => 'text-blue-700'],
            'pdi'                 => ['label' => 'PDI',                'bg' => 'bg-orange-100', 'text' => 'text-orange-700'],
            'siap_serah_terima'   => ['label' => 'Siap Serah Terima',  'bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
            'selesai'             => ['label' => 'Selesai',            'bg' => 'bg-green-100',  'text' => 'text-green-700'],
            'dibatalkan'          => ['label' => 'Dibatalkan',         'bg' => 'bg-red-100',    'text' => 'text-red-700'],
        ];
        $item = $map[$status] ?? ['label' => $status, 'bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
        return '<span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-lg ' . $item['bg'] . ' ' . $item['text'] . '">' . esc($item['label']) . '</span>';
    }
}

// Helper format rupiah (inline agar IDE tidak error)
if (!function_exists('_rp')) {
    function _rp(float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- ============================================= -->
    <!-- ERROR MESSAGE -->
    <!-- ============================================= -->
    <?php if ($error_message !== ''): ?>
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-5 py-4 rounded-xl mb-6 text-sm">
            <strong>Peringatan:</strong> <?= esc($error_message) ?>
        </div>
    <?php endif; ?>

    <!-- ============================================= -->
    <!-- HEADER SELAMAT DATANG -->
    <!-- ============================================= -->
    <div class="mb-8">
        <div class="flex items-center space-x-3 mb-2">
            <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                <?= esc($levelLabel) ?>
            </span>
        </div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
            Selamat Datang, <?= esc($nama) ?>
        </h1>
        <p class="text-gray-500 mt-1">
            <?= $sapaan ?> — Berikut ringkasan untuk Anda.
        </p>
    </div>


    <!-- ================================================================ -->
    <!-- DASHBOARD OWNER (Level 0)                                        -->
    <!-- ================================================================ -->
    <?php if ($level == 0): ?>

        <!-- --- 4 Kartu Statistik Utama --- -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

            <!-- Total Pendapatan -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">Total Pendapatan</span>
                    <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= _rp((float) ($ownerData['total_pendapatan'] ?? 0)) ?></p>
                <p class="text-xs text-gray-400 mt-1">Bulan ini: <?= _rp((float) ($ownerData['pendapatan_bulan_ini'] ?? 0)) ?></p>
            </div>

            <!-- Total Transaksi -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">Total Transaksi</span>
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= number_format((int) ($ownerData['total_transaksi'] ?? 0)) ?></p>
                <p class="text-xs text-gray-400 mt-1">
                    Selesai: <span class="text-green-600 font-medium"><?= (int) ($ownerData['selesai'] ?? 0) ?></span>
                    &middot; Dibatalkan: <span class="text-red-500 font-medium"><?= (int) ($ownerData['dibatalkan'] ?? 0) ?></span>
                </p>
            </div>

            <!-- Menunggu Bayar -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">Menunggu Bayar</span>
                    <div class="w-10 h-10 bg-yellow-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($ownerData['menunggu_bayar'] ?? 0) ?></p>
                <p class="text-xs text-gray-400 mt-1">Perlu diproses admin</p>
            </div>

            <!-- Siap Serah Terima -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">Siap Serah Terima</span>
                    <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($ownerData['siap_serah'] ?? 0) ?></p>
                <p class="text-xs text-gray-400 mt-1">Menunggu pengambilan</p>
            </div>
        </div>

        <!-- --- Pipeline & Distribusi --- -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

            <!-- Pipeline Transaksi -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-bold text-gray-900 mb-5">Pipeline Transaksi</h2>
                <?php
                $pipeline = [
                    ['label' => 'Menunggu Pembayaran', 'count' => (int) ($ownerData['menunggu_bayar'] ?? 0),   'color' => 'bg-yellow-500',  'bgBar' => 'bg-yellow-50'],
                    ['label' => 'Pembayaran Valid',    'count' => (int) ($ownerData['pembayaran_valid'] ?? 0), 'color' => 'bg-blue-500',    'bgBar' => 'bg-blue-50'],
                    ['label' => 'PDI',                 'count' => (int) ($ownerData['pdi_count'] ?? 0),        'color' => 'bg-orange-500',  'bgBar' => 'bg-orange-50'],
                    ['label' => 'Siap Serah Terima',   'count' => (int) ($ownerData['siap_serah'] ?? 0),      'color' => 'bg-purple-500',  'bgBar' => 'bg-purple-50'],
                    ['label' => 'Selesai',             'count' => (int) ($ownerData['selesai'] ?? 0),          'color' => 'bg-green-500',   'bgBar' => 'bg-green-50'],
                ];
                $maxPipeline = max(array_column($pipeline, 'count')) ?: 1;
                ?>
                <div class="space-y-3">
                    <?php foreach ($pipeline as $p): ?>
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-600"><?= $p['label'] ?></span>
                                <span class="font-bold text-gray-900"><?= $p['count'] ?></span>
                            </div>
                            <div class="w-full h-3 <?= $p['bgBar'] ?> rounded-full overflow-hidden">
                                <div class="h-full <?= $p['color'] ?> rounded-full transition-all duration-500" style="width: <?= ($p['count'] / $maxPipeline) * 100 ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Distribusi -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-bold text-gray-900 mb-5">Distribusi Transaksi Selesai</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                        <p class="text-xs text-gray-500 mb-1">Cash</p>
                        <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($ownerData['cash_count'] ?? 0) ?></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                        <p class="text-xs text-gray-500 mb-1">Leasing</p>
                        <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($ownerData['leasing_count'] ?? 0) ?></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                        <p class="text-xs text-gray-500 mb-1">Online</p>
                        <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($ownerData['online_count'] ?? 0) ?></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center">
                        <p class="text-xs text-gray-500 mb-1">Offline</p>
                        <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($ownerData['offline_count'] ?? 0) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- --- Tabel Transaksi Terakhir --- -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-bold text-gray-900">Transaksi Terakhir</h2>
                <a href="<?= base_url('/owner/transaksi') ?>" class="text-sm text-primary-600 font-medium hover:text-primary-700">Lihat Semua &rarr;</a>
            </div>
            <?php $recentList = $ownerData['recent_transaksi'] ?? []; ?>
            <?php if (empty($recentList)): ?>
                <p class="text-sm text-gray-400 text-center py-8">Belum ada transaksi.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Kode</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Customer</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Motor</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Total</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentList as $row): ?>
                                <tr class="border-b border-gray-50 hover:bg-gray-50">
                                    <td class="py-3 px-3 font-mono text-xs text-gray-600"><?= esc($row['kode_transaksi']) ?></td>
                                    <td class="py-3 px-3 text-gray-900"><?= esc($row['nama_lengkap']) ?></td>
                                    <td class="py-3 px-3 text-gray-600"><?= esc($row['nama_motor']) ?></td>
                                    <td class="py-3 px-3 font-medium text-gray-900"><?= _rp((float) $row['total_harga']) ?></td>
                                    <td class="py-3 px-3"><?= _badgeStatus($row['status_transaksi']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>


        <!-- ================================================================ -->
        <!-- DASHBOARD ADMIN (Level 1)                                         -->
        <!-- ================================================================ -->
    <?php elseif ($level == 1): ?>

        <!-- --- 4 Kartu Statistik --- -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">Total Motor</span>
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= number_format((int) ($adminData['total_motor'] ?? 0)) ?></p>
                <p class="text-xs text-gray-400 mt-1">Total stok: <?= number_format((int) ($adminData['total_stok'] ?? 0)) ?> unit</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">Cash Menunggu</span>
                    <div class="w-10 h-10 bg-yellow-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= count($adminData['antrian_cash'] ?? []) ?></p>
                <p class="text-xs text-gray-400 mt-1">Perlu divalidasi</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">Leasing Menunggu</span>
                    <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= count($adminData['antrian_leasing'] ?? []) ?></p>
                <p class="text-xs text-gray-400 mt-1">Perlu disetujui / ditolak</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">Hari Ini</span>
                    <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($adminData['transaksi_hari_ini'] ?? 0) ?></p>
                <p class="text-xs text-gray-400 mt-1">Stok habis: <span class="text-red-500 font-medium"><?= (int) ($adminData['stok_habis'] ?? 0) ?></span> tipe</p>
            </div>
        </div>

        <!-- --- Antrian Pembayaran & PDI --- -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

            <!-- Antrian Pembayaran -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-bold text-gray-900">Antrian Pembayaran</h2>
                    <a href="<?= base_url('/admin/pembayaran') ?>" class="text-sm text-primary-600 font-medium hover:text-primary-700">Lihat Semua &rarr;</a>
                </div>
                <?php
                $antrianCashList    = $adminData['antrian_cash'] ?? [];
                $antrianLeasingList = $adminData['antrian_leasing'] ?? [];
                $antrianBayarList   = array_merge($antrianCashList, $antrianLeasingList);
                ?>
                <?php if (empty($antrianBayarList)): ?>
                    <p class="text-sm text-gray-400 text-center py-6">Tidak ada antrian pembayaran.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach (array_slice($antrianBayarList, 0, 5) as $item): ?>
                            <div class="flex items-center justify-between py-2.5 px-4 bg-gray-50 rounded-xl">
                                <div>
                                    <p class="text-sm font-medium text-gray-900"><?= esc($item['nama_lengkap']) ?></p>
                                    <p class="text-xs text-gray-400"><?= esc($item['nama_motor']) ?> &middot; <?= esc($item['kode_transaksi']) ?></p>
                                </div>
                                <a href="<?= base_url('/admin/pembayaran/' . $item['transaksi_id']) ?>" class="text-xs bg-primary-600 text-white px-3 py-1.5 rounded-lg hover:bg-primary-700 transition font-medium">Proses</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Menunggu PDI -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-bold text-gray-900">Menunggu PDI</h2>
                    <span class="text-sm font-bold text-orange-600"><?= count($adminData['menunggu_pdi'] ?? []) ?></span>
                </div>
                <?php $menungguPdiList = $adminData['menunggu_pdi'] ?? []; ?>
                <?php if (empty($menungguPdiList)): ?>
                    <p class="text-sm text-gray-400 text-center py-6">Tidak ada transaksi menunggu PDI.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach (array_slice($menungguPdiList, 0, 5) as $item): ?>
                            <div class="flex items-center justify-between py-2.5 px-4 bg-gray-50 rounded-xl">
                                <div>
                                    <p class="text-sm font-medium text-gray-900"><?= esc($item['nama_motor']) ?></p>
                                    <p class="text-xs text-gray-400"><?= esc($item['nama_lengkap']) ?> &middot; <?= esc($item['kode_transaksi']) ?></p>
                                </div>
                                <span class="text-xs bg-orange-100 text-orange-700 px-3 py-1.5 rounded-lg font-medium">Menunggu Gudang</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- --- Tabel Siap Serah Terima --- -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-bold text-gray-900">Siap Serah Terima</h2>
                <span class="text-sm font-bold text-purple-600"><?= count($adminData['siap_serah'] ?? []) ?></span>
            </div>
            <?php $siapSerahList = $adminData['siap_serah'] ?? []; ?>
            <?php if (empty($siapSerahList)): ?>
                <p class="text-sm text-gray-400 text-center py-6">Tidak ada transaksi siap serah terima.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Kode</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Customer</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Motor</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Metode</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Tanggal ST</th>
                                <th class="text-left py-3 px-3 text-gray-500 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($siapSerahList as $item): ?>
                                <tr class="border-b border-gray-50 hover:bg-gray-50">
                                    <td class="py-3 px-3 font-mono text-xs"><?= esc($item['kode_transaksi']) ?></td>
                                    <td class="py-3 px-3"><?= esc($item['nama_lengkap']) ?></td>
                                    <td class="py-3 px-3"><?= esc($item['nama_motor']) ?></td>
                                    <td class="py-3 px-3">
                                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-md font-medium"><?= $item['metode_pembelian'] === 'online' ? 'Online' : 'Offline' ?></span>
                                    </td>
                                    <!-- PERBAIKAN: Tanggal dan Opsi Pengambilan -->
                                    <td class="py-3 px-3">
                                        <?php if (!empty($item['tanggal'])): ?>
                                            <span class="font-medium"><?= date('d M Y', strtotime($item['tanggal'])) ?></span><br>
                                            <span class="text-xs text-gray-400"><?= esc($item['waktu'] ?? '') ?> WIB</span>
                                            <?php if (isset($item['metode_pengambilan'])): ?>
                                                <span class="block text-xs mt-1 font-semibold <?= $item['metode_pengambilan'] === 'diantar' ? 'text-blue-600' : 'text-purple-600' ?>">
                                                    <?= $item['metode_pengambilan'] === 'diantar' ? '🚚 Diantar' : '🏪 Diambil' ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs italic">Belum dijadwalkan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-3">
                                        <a href="<?= base_url('/admin/serah-terima/' . $item['id']) ?>" class="text-xs bg-purple-600 text-white px-3 py-1.5 rounded-lg hover:bg-purple-700 transition font-medium">Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>


        <!-- ================================================================ -->
        <!-- DASHBOARD GUDANG (Level 2)                                       -->
        <!-- ================================================================ -->
    <?php elseif ($level == 2): ?>

        <!-- --- 3 Kartu Statistik --- -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">PDI Menunggu</span>
                    <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($gudangData['pdi_menunggu'] ?? 0) ?></p>
                <p class="text-xs text-gray-400 mt-1">Perlu diisi</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">PDI Lulus</span>
                    <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($gudangData['pdi_lulus'] ?? 0) ?></p>
                <p class="text-xs text-green-600 mt-1 font-medium">Lulus</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-gray-500 font-medium">Motor Siap</span>
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($gudangData['pdi_lulus'] ?? 0) ?></p>
                <p class="text-xs text-gray-400 mt-1">Total PDI Lulus</p>
            </div>
        </div>

        <!-- --- Antrian PDI --- -->
        <div class="mb-8">
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-bold text-gray-900">Antrian PDI</h2>
                    <a href="<?= base_url('/gudang/pdi') ?>" class="text-sm text-primary-600 font-medium hover:text-primary-700">Lihat Semua &rarr;</a>
                </div>
                <?php $antrianPdiList = $gudangData['antrian_pdi'] ?? []; ?>
                <?php if (empty($antrianPdiList)): ?>
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-gray-400">Tidak ada PDI yang menunggu saat ini.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach (array_slice($antrianPdiList, 0, 6) as $item): ?>
                            <a href="<?= base_url('/gudang/pdi/' . $item['id']) ?>" class="flex items-center justify-between py-4 px-5 bg-orange-50 hover:bg-orange-100 rounded-2xl transition group border border-orange-100">
                                <div>
                                    <p class="font-bold text-gray-900"><?= esc($item['nama_motor']) ?></p>
                                    <p class="text-xs text-gray-500 mt-0.5"><?= esc($item['nama_lengkap']) ?> &middot; <?= esc($item['kode_transaksi']) ?></p>
                                </div>
                                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- --- Jadwal Serah Terima Hari Ini --- -->
        <div class="mb-8">
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-bold text-gray-900">Jadwal Serah Terima Hari Ini</h2>
                    <a href="<?= base_url('/gudang/serah-terima') ?>" class="text-sm text-primary-600 font-medium hover:text-primary-700">Lihat Semua &rarr;</a>
                </div>
                <?php $jadwalHariIniList = $gudangData['jadwal_hari_ini'] ?? []; ?>
                <?php if (empty($jadwalHariIniList)): ?>
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-gray-400">Tidak ada jadwal serah terima hari ini.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($jadwalHariIniList as $item): ?>
                            <a href="<?= base_url('/gudang/serah-terima/' . $item['transaksi_id']) ?>" class="flex items-center justify-between py-3 px-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition group border border-blue-100">
                                <div>
                                    <p class="text-sm font-medium text-gray-900"><?= esc($item['nama_motor']) ?></p>
                                    <p class="text-xs text-gray-500"><?= esc($item['nama_lengkap']) ?> &middot; <?= esc($item['waktu']) ?></p>
                                </div>
                                <svg class="w-5 h-5 text-blue-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>


        <!-- ================================================================ -->
        <!-- DASHBOARD CUSTOMER (Level 3)                                      -->
        <!-- ================================================================ -->
    <?php elseif ($level == 3): ?>

        <!-- --- 6 Kartu Status --- -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <?php
            $custCards = [
                ['label' => 'Total',          'count' => (int) ($customerData['total_transaksi'] ?? 0),    'bg' => 'bg-gray-50',  'text' => 'text-gray-900'],
                ['label' => 'Menunggu Bayar', 'count' => (int) ($customerData['menunggu_bayar'] ?? 0),   'bg' => 'bg-yellow-50', 'text' => 'text-yellow-700'],
                ['label' => 'Bayar Valid',    'count' => (int) ($customerData['pembayaran_valid'] ?? 0), 'bg' => 'bg-blue-50',   'text' => 'text-blue-700'],
                ['label' => 'PDI',            'count' => (int) ($customerData['pdi_count'] ?? 0),        'bg' => 'bg-orange-50', 'text' => 'text-orange-700'],
                ['label' => 'Siap ST',        'count' => (int) ($customerData['siap_serah'] ?? 0),       'bg' => 'bg-purple-50', 'text' => 'text-purple-700'],
                ['label' => 'Selesai',        'count' => (int) ($customerData['selesai'] ?? 0),           'bg' => 'bg-green-50',  'text' => 'text-green-700'],
            ];
            ?>
            <?php foreach ($custCards as $card): ?>
                <div class="<?= $card['bg'] ?> rounded-2xl p-4 text-center">
                    <p class="text-2xl font-extrabold <?= $card['text'] ?>"><?= $card['count'] ?></p>
                    <p class="text-xs text-gray-500 mt-1"><?= $card['label'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- --- Daftar Transaksi --- -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-bold text-gray-900">Riwayat Transaksi Saya</h2>
                <a href="<?= base_url('/customer/transaksi') ?>" class="text-sm text-primary-600 font-medium hover:text-primary-700">Lihat Semua &rarr;</a>
            </div>

            <?php $custTransaksiList = $customerData['transaksi_list'] ?? []; ?>
            <?php if (empty($custTransaksiList)): ?>
                <div class="text-center py-16">
                    <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <p class="text-gray-400 mb-4">Anda belum memiliki transaksi.</p>
                    <a href="<?= base_url('/motor') ?>" class="inline-flex items-center text-sm text-primary-600 font-semibold hover:text-primary-700">
                        Jelajahi Katalog Motor
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($custTransaksiList as $row): ?>
                        <a href="<?= base_url('/customer/transaksi/' . $row['id']) ?>" class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-xl transition group gap-3">
                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-12 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                    <?php if (!empty($row['gambar_motor']) && file_exists(FCPATH . $row['gambar_motor'])): ?>
                                        <img src="<?= base_url($row['gambar_motor']) ?>" alt="" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 group-hover:text-primary-600 transition-colors"><?= esc($row['nama_motor']) ?></p>
                                    <p class="text-xs text-gray-400"><?= esc($row['kode_transaksi']) ?> &middot; <?= $row['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing' ?> &middot; <?= $row['metode_pembelian'] === 'online' ? 'Online' : 'Offline' ?></p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 sm:space-x-6">
                                <p class="text-sm font-bold text-gray-900"><?= _rp((float) $row['total_harga']) ?></p>
                                <?= _badgeStatus($row['status_transaksi']) ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- --- CTA --- -->
        <div class="mt-8 bg-dark rounded-2xl p-8 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-48 h-48 bg-primary-600 rounded-full filter blur-3xl opacity-20 translate-x-1/2 -translate-y-1/2"></div>
            <div class="relative">
                <h3 class="text-xl font-bold text-white mb-2">Ingin Tambah Motor Baru?</h3>
                <p class="text-gray-400 text-sm mb-5">Jelajahi katalog kami dan temukan motor impian Anda.</p>
                <a href="<?= base_url('/motor') ?>" class="inline-flex items-center px-6 py-3 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition">
                    Lihat Katalog
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

    <?php endif; ?>

</div>