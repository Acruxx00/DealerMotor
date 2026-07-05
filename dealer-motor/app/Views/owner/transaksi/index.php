<?= $this->include('templates/view_defaults') ?>
<?php
$list = $list ?? [];
$filters = $filters ?? ['status' => '', 'tipe_pembayaran' => '', 'metode_pembelian' => ''];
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
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Semua Transaksi <span class="text-sm font-normal text-gray-400">(Read-Only)</span></h1>

    <!-- Filter Sederhana -->
    <div class="bg-white rounded-2xl border border-gray-100 p-4 mb-6">
        <form method="get" action="<?= base_url('/owner/transaksi') ?>" class="flex flex-wrap items-end gap-3">
            <select name="status" class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                <option value="">Semua Status</option>
                <option value="menunggu_pembayaran" <?= ($filters['status'] ?? '') === 'menunggu_pembayaran' ? 'selected' : '' ?>>Menunggu Bayar</option>
                <option value="pembayaran_valid" <?= ($filters['status'] ?? '') === 'pembayaran_valid' ? 'selected' : '' ?>>Pembayaran Valid</option>
                <option value="pdi" <?= ($filters['status'] ?? '') === 'pdi' ? 'selected' : '' ?>>PDI</option>
                <option value="siap_serah_terima" <?= ($filters['status'] ?? '') === 'siap_serah_terima' ? 'selected' : '' ?>>Siap Serah Terima</option>
                <option value="selesai" <?= ($filters['status'] ?? '') === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                <option value="dibatalkan" <?= ($filters['status'] ?? '') === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
            </select>
            <select name="tipe_pembayaran" class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                <option value="">Semua Pembayaran</option>
                <option value="cash" <?= ($filters['tipe_pembayaran'] ?? '') === 'cash' ? 'selected' : '' ?>>Cash</option>
                <option value="leasing" <?= ($filters['tipe_pembayaran'] ?? '') === 'leasing' ? 'selected' : '' ?>>Leasing</option>
            </select>
            <select name="metode_pembelian" class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                <option value="">Semua Metode</option>
                <option value="online" <?= ($filters['metode_pembelian'] ?? '') === 'online' ? 'selected' : '' ?>>Online</option>
                <option value="offline" <?= ($filters['metode_pembelian'] ?? '') === 'offline' ? 'selected' : '' ?>>Offline</option>
            </select>
            <button type="submit" class="bg-dark text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-700 transition">Filter</button>
            <a href="<?= base_url('/owner/transaksi') ?>" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2.5">Reset</a>
        </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Kode</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Tanggal</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Customer</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Motor</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Bayar</th>
                        <th class="text-right py-3 px-4 text-gray-500 font-medium">Total</th>
                        <th class="text-center py-3 px-4 text-gray-500 font-medium">Status</th>
                        <th class="text-center py-3 px-4 text-gray-500 font-medium">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($list)): ?>
                        <tr>
                            <td colspan="9" class="py-12 text-center text-gray-400">Tidak ada transaksi.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($list as $row): ?>
                            <tr class="border-b border-gray-50 hover:bg-gray-50">
                                <td class="py-3 px-4 font-mono text-xs"><?= esc($row['kode_transaksi']) ?></td>
                                <td class="py-3 px-4 text-gray-600 text-xs"><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                                <td class="py-3 px-4">
                                    <p class="font-medium text-gray-900"><?= esc($row['nama_lengkap']) ?></p>
                                    <p class="text-xs text-gray-400"><?= esc($row['email']) ?></p>
                                </td>
                                <td class="py-3 px-4 text-gray-700"><?= esc($row['nama_motor']) ?></td>
                                <td class="py-3 px-4">
                                    <span class="text-xs font-medium px-2 py-0.5 rounded <?= $row['tipe_pembayaran'] === 'cash' ? 'bg-green-50 text-green-700' : 'bg-blue-50 text-blue-700' ?>">
                                        <?= $row['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing' ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-medium"><?= _rp((float) $row['total_harga']) ?></td>
                                <td class="py-3 px-4 text-center"><?= _badgeStatus($row['status_transaksi']) ?></td>
                                <td class="py-3 px-4 text-center">
                                    <a href="<?= base_url('/owner/transaksi/' . $row['id']) ?>" class="text-xs text-primary-600 font-medium hover:text-primary-700">Lihat</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>