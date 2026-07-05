<?= $this->include('templates/view_defaults') ?>
<?php
$list = $list ?? [];
if (!function_exists('_badgeStatus')) {
    function _badgeStatus(string $s): string
    {
        $m = ['menunggu_pembayaran' => ['label' => 'Menunggu Bayar', 'bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'], 'pembayaran_valid' => ['label' => 'Bayar Valid', 'bg' => 'bg-blue-100', 'text' => 'text-blue-700'], 'pdi' => ['label' => 'PDI', 'bg' => 'bg-orange-100', 'text' => 'text-orange-700'], 'siap_serah_terima' => ['label' => 'Siap ST', 'bg' => 'bg-purple-100', 'text' => 'text-purple-700'], 'selesai' => ['label' => 'Selesai', 'bg' => 'bg-green-100', 'text' => 'text-green-700'], 'dibatalkan' => ['label' => 'Dibatalkan', 'bg' => 'bg-red-100', 'text' => 'text-red-700']];
        $i = $m[$s] ?? ['label' => $s, 'bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
        return '<span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-lg ' . $i['bg'] . ' ' . $i['text'] . '">' . esc($i['label']) . '</span>';
    }
}
if (!function_exists('_rp')) {
    function _rp(float $a): string
    {
        return 'Rp ' . number_format($a, 0, ',', '.');
    }
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Serah Terima</h1>

    <?php if (empty($list)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <p class="text-gray-400">Belum ada data serah terima.</p>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($list as $item): ?>
                <a href="<?= base_url('/gudang/serah-terima/' . $item['transaksi_id']) ?>"
                    class="flex flex-col sm:flex-row sm:items-center justify-between p-5 bg-white border border-gray-100 hover:shadow-md rounded-2xl transition gap-3">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-1">
                            <h3 class="font-semibold text-gray-900"><?= esc($item['nama_motor']) ?></h3>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded
                                <?= $item['status'] === 'selesai' ? 'bg-green-100 text-green-700' : ($item['status'] === 'dibatalkan' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                <?= ucfirst($item['status']) ?>
                            </span>
                        </div>
                        <p class="text-xs text-gray-500">
                            <?= esc($item['nama_lengkap']) ?> &middot; <?= esc($item['no_telepon']) ?> &middot;
                            <?= esc($item['merek']) ?> &middot;
                            <?= $item['tanggal'] ? date('d M Y', strtotime($item['tanggal'])) : '-' ?>
                            <?= !empty($item['waktu']) ? '&middot; ' . esc($item['waktu']) : '' ?>
                        </p>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>