<?= $this->include('templates/view_defaults') ?>
<?php
$list = $list ?? [];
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
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Transaksi Offline</h1>
        <a href="<?= base_url('/admin/transaksi-offline/create') ?>" class="bg-primary-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-700 transition">+ Buat Transaksi</a>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Kode</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Customer</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Motor</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Pembayaran</th>
                        <th class="text-right py-3 px-4 text-gray-500 font-medium">Total</th>
                        <th class="text-center py-3 px-4 text-gray-500 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list as $r): ?>
                        <tr class="border-b border-gray-50 hover:bg-gray-50">
                            <td class="py-3 px-4 font-mono text-xs"><?= esc($r['kode_transaksi']) ?></td>
                            <td class="py-3 px-4">
                                <p class="font-medium"><?= esc($r['nama_lengkap']) ?></p>
                                <p class="text-xs text-gray-400"><?= esc($r['nik']) ?></p>
                            </td>
                            <td class="py-3 px-4"><?= esc($r['nama_motor']) ?> - <?= esc($r['warna']) ?></td>
                            <td class="py-3 px-4"><?= $r['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing' ?></td>
                            <td class="py-3 px-4 text-right font-medium"><?= _rp((float) $r['total_harga']) ?></td>
                            <td class="py-3 px-4 text-center"><?= _badgeStatus($r['status_transaksi']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>