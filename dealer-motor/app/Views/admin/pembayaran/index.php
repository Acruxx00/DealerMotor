<?= $this->include('templates/view_defaults') ?>
<?php
$antrianCash = $antrianCash ?? [];
$antrianLeasing = $antrianLeasing ?? [];
if (!function_exists('_rp')) {
    function _rp(float $a): string
    {
        return 'Rp ' . number_format($a, 0, ',', '.');
    }
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Validasi Pembayaran</h1>

    <!-- Cash -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
        <h2 class="font-bold text-gray-900 mb-4">Pembayaran Cash Menunggu <span class="text-sm font-normal text-gray-400">(<?= count($antrianCash) ?>)</span></h2>
        <?php if (empty($antrianCash)): ?>
            <p class="text-sm text-gray-400 text-center py-4">Tidak ada.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($antrianCash as $a): ?>
                    <a href="<?= base_url('/admin/pembayaran/' . $a['transaksi_id']) ?>" class="flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-xl transition">
                        <div>
                            <p class="text-sm font-medium"><?= esc($a['nama_lengkap']) ?></p>
                            <p class="text-xs text-gray-400"><?= esc($a['nama_motor']) ?> &middot; <?= esc($a['kode_transaksi']) ?> &middot; <?= _rp((float) $a['total_harga']) ?></p>
                        </div>
                        <span class="text-xs bg-yellow-100 text-yellow-700 px-3 py-1.5 rounded-lg font-medium">Proses</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Leasing -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h2 class="font-bold text-gray-900 mb-4">Leasing Menunggu Persetujuan <span class="text-sm font-normal text-gray-400">(<?= count($antrianLeasing) ?>)</span></h2>
        <?php if (empty($antrianLeasing)): ?>
            <p class="text-sm text-gray-400 text-center py-4">Tidak ada.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($antrianLeasing as $a): ?>
                    <a href="<?= base_url('/admin/pembayaran/' . $a['transaksi_id']) ?>" class="flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-xl transition">
                        <div>
                            <p class="text-sm font-medium"><?= esc($a['nama_lengkap']) ?> — <?= esc($a['nama_leasing']) ?></p>
                            <p class="text-xs text-gray-400"><?= esc($a['nama_motor']) ?> &middot; <?= esc($a['kode_transaksi']) ?> &middot; DP: <?= _rp((float) $a['dp']) ?> &middot; <?= $a['tenor'] ?>bln</p>
                        </div>
                        <span class="text-xs bg-orange-100 text-orange-700 px-3 py-1.5 rounded-lg font-medium">Proses</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>