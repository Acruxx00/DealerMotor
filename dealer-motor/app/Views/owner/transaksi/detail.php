<?= $this->include('templates/view_defaults') ?>
<?php
$transaksi         = $transaksi ?? [];
$pembayaranCash    = $pembayaranCash ?? [];
$pembayaranLeasing = $pembayaranLeasing ?? [];
$pdiData           = $pdiData ?? [];
$serahTerimaData   = $serahTerimaData ?? [];
if (!function_exists('_rp')) {
    function _rp(float $a): string
    {
        return 'Rp ' . number_format($a, 0, ',', '.');
    }
}
if (!function_exists('_badgeStatus')) {
    function _badgeStatus(string $s): string
    {
        $m = ['menunggu_pembayaran' => ['label' => 'Menunggu Bayar', 'bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'], 'pembayaran_valid' => ['label' => 'Pembayaran Valid', 'bg' => 'bg-blue-100', 'text' => 'text-blue-700'], 'pdi' => ['label' => 'PDI', 'bg' => 'bg-orange-100', 'text' => 'text-orange-700'], 'siap_serah_terima' => ['label' => 'Siap Serah Terima', 'bg' => 'bg-purple-100', 'text' => 'text-purple-700'], 'selesai' => ['label' => 'Selesai', 'bg' => 'bg-green-100', 'text' => 'text-green-700'], 'dibatalkan' => ['label' => 'Dibatalkan', 'bg' => 'bg-red-100', 'text' => 'text-red-700']];
        $i = $m[$s] ?? ['label' => $s, 'bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
        return '<span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-lg ' . $i['bg'] . ' ' . $i['text'] . '">' . esc($i['label']) . '</span>';
    }
}

// Helper untuk render checklist PDI dari JSON
if (!function_exists('_renderChecklist')) {
    function _renderChecklist(?string $json): string
    {
        if (empty($json)) return '<p class="text-sm text-gray-400">Belum diisi.</p>';
        $items = json_decode($json, true);
        if (!is_array($items)) return '<p class="text-sm text-red-500">Format data error.</p>';

        $html = '<div class="space-y-1">';
        foreach ($items as $item) {
            $icon = $item['status'] ? '✅' : '❌';
            $color = $item['status'] ? 'text-green-600' : 'text-red-500';
            $html .= '<p class="text-sm"><span class="' . $color . ' mr-1">' . $icon . '</span>' . esc($item['item']) . '</p>';
        }
        $html .= '</div>';
        return $html;
    }
}
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
        <a href="<?= base_url('/owner/transaksi') ?>" class="hover:text-gray-600">Transaksi</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-700 font-medium"><?= esc($transaksi['kode_transaksi']) ?></span>
    </nav>

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900"><?= esc($transaksi['kode_transaksi']) ?></h1>
                <p class="text-xs text-gray-400 mt-1"><?= date('d F Y H:i:s', strtotime($transaksi['created_at'])) ?></p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-xs font-medium px-2 py-0.5 rounded <?= $transaksi['tipe_pembayaran'] === 'cash' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' ?>">
                    <?= $transaksi['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing' ?>
                </span>
                <span class="text-xs font-medium px-2 py-0.5 rounded <?= $transaksi['metode_pembelian'] === 'online' ? 'bg-gray-100 text-gray-600' : 'bg-gray-800 text-white' ?>">
                    <?= $transaksi['metode_pembelian'] === 'online' ? 'Online' : 'Offline' ?>
                </span>
                <?= _badgeStatus($transaksi['status_transaksi']) ?>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Kolom Kiri -->
        <div class="space-y-6">

            <!-- Info Customer -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-900 text-sm mb-3">Data Customer</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Nama</span><span class="font-medium"><?= esc($transaksi['nama_lengkap']) ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">NIK</span><span class="font-medium font-mono"><?= esc($transaksi['nik']) ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Telepon</span><span class="font-medium"><?= esc($transaksi['no_telepon']) ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Email</span><span class="font-medium"><?= esc($transaksi['email']) ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Alamat</span><span class="font-medium text-right max-w-[200px]"><?= esc($transaksi['alamat']) ?></span></div>
                </div>
            </div>

            <!-- Info Motor -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <h3 class="font-semibold text-gray-900 text-sm mb-3">Data Motor</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Motor</span><span class="font-medium"><?= esc($transaksi['nama_motor']) ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Merek/Tipe</span><span class="font-medium"><?= esc($transaksi['merek']) ?> / <?= esc($transaksi['tipe']) ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Warna/Tahun</span><span class="font-medium"><?= esc($transaksi['warna']) ?> / <?= $transaksi['tahun'] ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Deskripsi</span></div>
                </div>
                <?php if (!empty($transaksi['deskripsi'])): ?>
                    <p class="text-sm text-gray-600 mt-1"><?= nl2br(esc($transaksi['deskripsi'])) ?></p>
                <?php endif; ?>
            </div>

            <!-- Harga -->
            <div class="bg-red-50 border border-red-100 rounded-2xl p-5">
                <h3 class="font-semibold text-red-800 text-sm mb-3">Rincian Harga</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-red-600">Harga OTR</span><span class="font-bold text-red-800"><?= _rp((float) $transaksi['total_harga']) ?></span></div>
                    <?php if ($transaksi['tipe_pembayaran'] === 'leasing' && !empty($pembayaranLeasing)): ?>
                        <div class="flex justify-between"><span class="text-gray-600">DP</span><span class="font-medium"><?= _rp((float) $pembayaranLeasing['dp']) ?></span></div>
                        <div class="flex justify-between"><span class="text-gray-600">Tenor</span><span class="font-medium"><?= $pembayaranLeasing['tenor'] ?> Bulan</span></div>
                        <div class="flex justify-between"><span class="text-gray-600">Cicilan/Bulan</span><span class="font-medium text-blue-700"><?= _rp((float) $pembayaranLeasing['cicilan_per_bulan']) ?></span></div>
                        <div class="flex justify-between"><span class="text-gray-600">Leasing</span><span class="font-medium"><?= esc($pembayaranLeasing['nama_leasing']) ?></span></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="space-y-6">

            <!-- Status Pembayaran Cash -->
            <?php if ($transaksi['tipe_pembayaran'] === 'cash' && !empty($pembayaranCash)): ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Pembayaran Cash</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-gray-500">Status</span>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg <?= $pembayaranCash['status'] === 'valid' ? 'bg-green-100 text-green-700' : ($pembayaranCash['status'] === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                <?= ucfirst($pembayaranCash['status']) ?>
                            </span>
                        </div>
                        <div class="flex justify-between"><span class="text-gray-500">Metode</span><span class="font-medium"><?= $pembayaranCash['metode'] === 'online' ? 'Online' : 'Offline' ?></span></div>
                        <?php if (!empty($pembayaranCash['bukti_transfer'])): ?>
                            <div class="flex justify-between"><span class="text-gray-500">Bukti diupload</span><span class="text-xs text-gray-400"><?= date('d M Y H:i', strtotime($pembayaranCash['created_at'])) ?></span></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Status Leasing -->
            <?php if ($transaksi['tipe_pembayaran'] === 'leasing' && !empty($pembayaranLeasing)): ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Pembayaran Leasing</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-gray-500">Status</span>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg <?= $pembayaranLeasing['status_leasing'] === 'disetujui' ? 'bg-green-100 text-green-700' : ($pembayaranLeasing['status_leasing'] === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                <?= ucfirst($pembayaranLeasing['status_leasing']) ?>
                            </span>
                        </div>
                        <div class="flex justify-between"><span class="text-gray-500">Leasing</span><span class="font-medium"><?= esc($pembayaranLeasing['nama_leasing']) ?></span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Tenor</span><span class="font-medium"><?= $pembayaranLeasing['tenor'] ?> Bulan</span></div>
                        <div class="flex justify-between"><span class="text-gray-500">DP</span><span class="font-medium"><?= _rp((float) $pembayaranLeasing['dp']) ?></span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Cicilan/Bulan</span><span class="font-medium text-blue-700"><?= _rp((float) $pembayaranLeasing['cicilan_per_bulan']) ?></span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Metode</span><span class="font-medium"><?= $pembayaranLeasing['metode'] === 'online' ? 'Online' : 'Offline' ?></span></div>
                        <?php if (!empty($pembayaranLeasing['bukti_transfer'])): ?>
                            <div class="flex justify-between"><span class="text-gray-500">Bukti diupload</span><span class="text-xs text-gray-400"><?= date('d M Y H:i', strtotime($pembayaranLeasing['created_at'])) ?></span></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- PDI -->
            <?php if (!empty($pdiData)): ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">PDI (Pre-Delivery Inspection)</h3>
                    <div class="flex justify-between mb-3">
                        <span class="text-gray-500 text-sm">Status</span>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-lg <?= $pdiData['status'] === 'lulus' ? 'bg-green-100 text-green-700' : ($pdiData['status'] === 'gagal' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                            <?= ucfirst($pdiData['status']) ?>
                        </span>
                    </div>

                    <?php if ($pdiData['status'] !== 'menunggu'): ?>
                        <!-- Body -->
                        <div class="mb-3">
                            <p class="text-xs font-semibold text-gray-600 mb-1">Body</p>
                            <?= _renderChecklist($pdiData['body']) ?>
                        </div>
                        <!-- Rangka -->
                        <div class="mb-3">
                            <p class="text-xs font-semibold text-gray-600 mb-1">Rangka</p>
                            <?= _renderChecklist($pdiData['rangka']) ?>
                        </div>
                        <!-- Listrik -->
                        <div class="mb-3">
                            <p class="text-xs font-semibold text-gray-600 mb-1">Listrik</p>
                            <?= _renderChecklist($pdiData['listrik']) ?>
                        </div>
                        <!-- Mesin -->
                        <div class="mb-3">
                            <p class="text-xs font-semibold text-gray-600 mb-1">Mesin</p>
                            <?= _renderChecklist($pdiData['mesin']) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($pdiData['catatan'])): ?>
                        <div class="bg-gray-50 rounded-xl p-3 mt-3">
                            <p class="text-xs text-gray-600"><strong>Catatan:</strong> <?= esc($pdiData['catatan']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Serah Terima -->
            <?php if (!empty($serahTerimaData)): ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Serah Terima</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-gray-500">Tanggal</span><span class="font-medium"><?= date('d F Y', strtotime($serahTerimaData['tanggal'])) ?></span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Waktu</span><span class="font-medium"><?= esc($serahTerimaData['waktu']) ?></span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Status</span>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg <?= $serahTerimaData['status'] === 'selesai' ? 'bg-green-100 text-green-700' : ($serahTerimaData['status'] === 'dibatalkan' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                <?= ucfirst($serahTerimaData['status']) ?>
                            </span>
                        </div>
                    </div>
                    <?php if (!empty($serahTerimaData['keterangan'])): ?>
                        <div class="bg-gray-50 rounded-xl p-3 mt-3">
                            <p class="text-xs text-gray-600"><strong>Keterangan:</strong> <?= esc($serahTerimaData['keterangan']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Tanggal Serah Terima (jika ada) -->
            <?php if (!empty($transaksi['tanggal_serah_terima'])): ?>
                <div class="bg-purple-50 border border-purple-200 rounded-2xl p-5">
                    <h3 class="font-semibold text-purple-800 text-sm mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Jadwal Serah Terima
                    </h3>
                    <p class="text-sm text-purple-700"><?= date('l, d F Y', strtotime($transaksi['tanggal_serah_terima'])) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>