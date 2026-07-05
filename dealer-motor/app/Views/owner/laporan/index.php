<?= $this->include('templates/view_defaults') ?>
<?php
$data = $data ?? [];
$filters = $filters ?? ['tanggal_mulai' => '', 'tanggal_selesai' => '', 'status' => '', 'tipe_pembayaran' => '', 'metode_pembelian' => ''];
if (!function_exists('_rp')) {
    function _rp(float $a): string
    {
        return 'Rp ' . number_format($a, 0, ',', '.');
    }
}
if (!function_exists('_badgeStatus')) {
    function _badgeStatus(string $s): string
    {
        $m = ['menunggu_pembayaran' => ['label' => 'Menunggu Bayar', 'bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'], 'pembayaran_valid' => ['label' => 'Bayar Valid', 'bg' => 'bg-blue-100', 'text' => 'text-blue-700'], 'pdi' => ['label' => 'PDI', 'bg' => 'bg-orange-100', 'text' => 'text-orange-700'], 'siap_serah_terima' => ['label' => 'Siap ST', 'bg' => 'bg-purple-100', 'text' => 'text-purple-700'], 'selesai' => ['label' => 'Selesai', 'bg' => 'bg-green-100', 'text' => 'text-green-700'], 'dibatalkan' => ['label' => 'Dibatalkan', 'bg' => 'bg-red-100', 'text' => 'text-red-700']];
        $i = $m[$s] ?? ['label' => $s, 'bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
        return '<span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-lg ' . $i['bg'] . ' ' . $i['text'] . '">' . esc($i['label']) . '</span>';
    }
}
$statusOptions = $statusOptions ?? [];
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Laporan</h1>
        <a href="<?= base_url('/owner/laporan/excel?' . http_build_query($filters)) ?>" class="bg-green-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-green-700 transition flex items-center space-x-2 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m0 0l3-3m0 0h3m-6 0h6m2 2h10a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2-2V6a2 2 0 012-2m2 0a2 2 0 002 2v10a2 2 0 002-2H6a2 2 0 00-2-2V6a2 2 0 012-2zM4 16a4 4 0 100 8 4 4 0 000-8z" />
            </svg>
            Export Excel
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
        <form method="get" action="<?= base_url('/owner/laporan') ?>" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="<?= esc($filters['tanggal_mulai']) ?>"
                    class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 w-40">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="<?= esc($filters['tanggal_selesai']) ?>"
                    class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 w-40">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select name="status" class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    <?php foreach ($statusOptions as $val => $label): ?>
                        <option value="<?= $val ?>" <?= ($filters['status'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Pembayaran</label>
                <select name="tipe_pembayaran" class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    <option value="" <?= empty($filters['tipe_pembayaran']) ? 'selected' : '' ?>>Semua</option>
                    <option value="cash" <?= ($filters['tipe_pembayaran'] ?? '') === 'cash' ? 'selected' : '' ?>>Cash</option>
                    <option value="leasing" <?= ($filters['tipe_pembayaran'] ?? '') === 'leasing' ? 'selected' : '' ?>>Leasing</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Metode</label>
                <select name="metode_pembelian" class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    <option value="" <?= empty($filters['metode_pembelian']) ? 'selected' : '' ?>>Semua</option>
                    <option value="online" <?= ($filters['metode_pembelian'] ?? '') === 'online' ? 'selected' : '' ?>>Online</option>
                    <option value="offline" <?= ($filters['metode_pembelian'] ?? '') === 'offline' ? 'selected' : '' ?>>Offline</option>
                </select>
            </div>
            <button type="submit" class="bg-dark text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-700 transition">
                Filter
            </button>
            <a href="<?= base_url('/owner/laporan') ?>" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2.5">Reset</a>
        </form>
    </div>

    <!-- Statistik Ringkas -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
            <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($data['totalTransaksi'] ?? 0) ?></p>
            <p class="text-xs text-gray-500">Total Transaksi</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
            <p class="text-2xl font-extrabold text-green-700"><?= _rp((float) ($data['totalPendapatan'] ?? 0)) ?></p>
            <p class="text-xs text-gray-500">Pendapatan Selesai</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
            <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($data['selesaiCount'] ?? 0) ?></p>
            <p class="text-xs text-gray-500">Transaksi Selesai</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
            <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($data['cashCount'] ?? 0) ?></p>
            <p class="text-xs text-gray-500">Cash</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
            <p class="text-2xl font-extrabold text-gray-900"><?= (int) ($data['leasingCount'] ?? 0) ?></p>
            <p class="text-xs text-gray-500">Leasing</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
            <p class="text-sm font-medium text-gray-500 mb-0.5">Online / Offline</p>
            <p class="text-lg font-extrabold text-gray-900"><?= (int) ($data['onlineCount'] ?? 0) ?> / <?= (int) ($data['offlineCount'] ?? 0) ?></p>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Kode</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Tanggal</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Customer</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">NIK</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Motor</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Bayar</th>
                        <th class="text-right py-3 px-4 text-gray-500 font-medium">Total</th>
                        <th class="text-center py-3 px-4 text-gray-500 font-medium">Status</th>
                        <th class="text-center py-3 px-4 text-gray-500 font-medium">Metode</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Serah Terima</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['data'])): ?>
                        <tr>
                            <td colspan="11" class="py-12 text-center text-gray-400">Tidak ada data untuk filter ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data['data'] as $row): ?>
                            <tr class="border-b border-gray-50 hover:bg-gray-50">
                                <td class="py-3 px-4 font-mono text-xs"><?= esc($row['kode_transaksi']) ?></td>
                                <td class="py-3 px-4 text-gray-600 text-xs"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                <td class="py-3 px-4 font-medium"><?= esc($row['nama_lengkap']) ?></td>
                                <td class="py-3 px-4 font-mono text-xs text-gray-600"><?= esc($row['nik']) ?></td>
                                <td class="py-3 px-4 text-gray-700"><?= esc($row['nama_motor']) ?></td>
                                <td class="py-3 px-4">
                                    <span class="text-xs font-medium px-2 py-0.5 rounded <?= $row['tipe_pembayaran'] === 'cash' ? 'bg-green-50 text-green-700' : 'bg-blue-50 text-blue-700' ?>">
                                        <?= $row['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing' ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-medium"><?= _rp((float) $row['total_harga']) ?></td>
                                <td class="py-3 px-4 text-center"><?= _badgeStatus($row['status_transaksi']) ?></td>
                                <td class="py-3 px-4 text-center">
                                    <span class="text-xs font-medium px-2 py-0.5 rounded <?= $row['metode_pembelian'] === 'online' ? 'bg-gray-100 text-gray-600' : 'bg-gray-800 text-white' ?>">
                                        <?= $row['metode_pembelian'] === 'online' ? 'Online' : 'Offline' ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <?php if (!empty($row['metode_pengambilan'])): ?>
                                        <div class="text-[10px] leading-tight">
                                            <span class="font-bold text-gray-700"><?= $row['metode_pengambilan'] === 'diantar' ? '🚚 Diantar' : '🏪 Ambil' ?></span><br>
                                            <span class="text-gray-500"><?= $row['status_serah_terima'] === 'selesai' ? '✅ Selesai' : '⏳ Menunggu' ?></span>
                                            <?php if ($row['metode_pengambilan'] === 'diantar'): ?>
                                                <br><span class="text-blue-600 font-medium">Status: <?= esc(ucwords(str_replace('_', ' ', $row['status_pengiriman'] ?? 'menunggu'))) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-400 italic">Belum dijadwalkan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>