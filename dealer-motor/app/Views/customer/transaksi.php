<?= $this->include('templates/view_defaults') ?>

<?php
 $transaksiList = $transaksiList ?? [];
if (!function_exists('_badgeStatus')) {
    function _badgeStatus(string $status): string
    {
        $map = [
            'menunggu_pembayaran' => ['label' => 'Menunggu Bayar',   'bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'],
            'pembayaran_valid'    => ['label' => 'Bayar Valid',      'bg' => 'bg-blue-100',   'text' => 'text-blue-700'],
            'pdi'                 => ['label' => 'PDI',               'bg' => 'bg-orange-100', 'text' => 'text-orange-700'],
            'siap_serah_terima'   => ['label' => 'Siap ST',          'bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
            'selesai'             => ['label' => 'Selesai',           'bg' => 'bg-green-100',  'text' => 'text-green-700'],
            'dibatalkan'          => ['label' => 'Dibatalkan',        'bg' => 'bg-red-100',    'text' => 'text-red-700'],
        ];
        $item = $map[$status] ?? ['label' => $status, 'bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
        return '<span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-lg ' . $item['bg'] . ' ' . $item['text'] . '">' . esc($item['label']) . '</span>';
    }
}
if (!function_exists('_rp')) {
    function _rp(float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Transaksi Saya</h1>

    <?php if (empty($transaksiList)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <p class="text-gray-400 mb-4">Belum ada transaksi.</p>
            <a href="<?= base_url('/motor') ?>" class="inline-flex items-center text-sm text-primary-600 font-semibold hover:text-primary-700">Jelajahi Katalog &rarr;</a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($transaksiList as $row): ?>
                <a href="<?= base_url('/customer/transaksi/' . $row['id']) ?>"
                    class="flex flex-col sm:flex-row sm:items-center justify-between p-5 bg-white border border-gray-100 hover:shadow-lg hover:border-gray-200 rounded-2xl transition group gap-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-20 h-14 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                            <?php if (!empty($row['gambar_motor']) && file_exists(FCPATH . $row['gambar_motor'])): ?>
                                <img src="<?= base_url($row['gambar_motor']) ?>" alt="" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900 group-hover:text-primary-600 transition-colors"><?= esc($row['nama_motor']) ?></p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                <?= esc($row['kode_transaksi']) ?> &middot;
                                <?= $row['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing' ?> &middot;
                                <?= date('d M Y', strtotime($row['created_at'])) ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-5">
                        <p class="text-sm font-bold text-gray-900 whitespace-nowrap"><?= _rp((float) $row['total_harga']) ?></p>
                        <?= _badgeStatus($row['status_transaksi']) ?>
                        <svg class="w-5 h-5 text-gray-300 group-hover:text-primary-500 transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>