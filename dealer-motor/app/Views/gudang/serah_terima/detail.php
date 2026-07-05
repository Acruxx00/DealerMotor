<?= $this->include('templates/view_defaults') ?>
<?php
$detail = $detail ?? [];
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

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <nav class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
        <a href="<?= base_url('/gudang/serah-terima') ?>" class="hover:text-gray-600">Serah Terima</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-700 font-medium"><?= esc($detail['nama_motor']) ?></span>
    </nav>

    <!-- Status -->
    <div class="flex items-center justify-between bg-white rounded-2xl border border-gray-100 p-5 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900"><?= esc($detail['kode_transaksi']) ?></h1>
            <p class="text-sm text-gray-500"><?= esc($detail['metode_pembelian']) === 'online' ? 'Online' : 'Offline' ?></p>
        </div>
        <?= _badgeStatus($detail['status_transaksi']) ?>
    </div>

    <!-- Jadwal -->
    <?php if (!empty($detail['tanggal'])): ?>
        <div class="bg-purple-50 border border-purple-200 rounded-2xl p-5 mb-6">
            <h3 class="font-bold text-purple-800 mb-3">
                <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Jadwal Serah Terima
            </h3>
            <div class="grid grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="text-purple-600 font-medium text-2xl"><?= date('d', strtotime($detail['tanggal'])) ?></p>
                    <p class="text-purple-500"><?= date('F Y', strtotime($detail['tanggal'])) ?></p>
                </div>
                <div>
                    <p class="text-purple-600 font-medium text-2xl"><?= esc($detail['waktu']) ?></p>
                    <p class="text-purple-500">Waktu</p>
                </div>
                <div>
                    <span class="text-xs font-semibold px-3 py-1 rounded-lg
                        <?= $detail['status'] === 'selesai' ? 'bg-green-100 text-green-700' : ($detail['status'] === 'dibatalkan' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                        <?= ucfirst($detail['status']) ?>
                    </span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Info Customer -->
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
        <h3 class="font-bold text-gray-900 text-sm mb-3">Data Customer</h3>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><span class="text-gray-500">Nama</span><br><span class="font-medium"><?= esc($detail['nama_lengkap']) ?></span></div>
            <div><span class="text-gray-500">NIK</span><br><span class="font-medium font-mono"><?= esc($detail['nik']) ?></span></div>
            <div><span class="text-gray-500">Telepon</span><br><span class="font-medium"><?= esc($detail['no_telepon']) ?></span></div>
            <div><span class="text-gray-500">Alamat</span><br><span class="font-medium"><?= esc($detail['alamat']) ?></span></div>
        </div>
    </div>

    <!-- Info Motor -->
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
        <h3 class="font-bold text-gray-900 text-sm mb-3">Data Motor</h3>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><span class="text-gray-500">Motor</span><br><span class="font-medium"><?= esc($detail['nama_motor']) ?></span></div>
            <div><span class="text-gray-500">Merek/Tipe</span><br><span class="font-medium"><?= esc($detail['merek']) ?> <?= esc($detail['tipe']) ?></span></div>
            <div><span class="text-gray-500">Warna/Tahun</span><br><span class="font-medium"><?= esc($detail['warna']) ?> / <?= $detail['tahun'] ?></span></div>
            <div><span class="text-gray-500">Harga</span><br><span class="font-bold text-primary-700"><?= _rp((float) $detail['total_harga']) ?></span></div>
        </div>
        <?php if (!empty($detail['deskripsi'])): ?>
            <p class="text-sm text-gray-500 mt-3"><?= esc($detail['deskripsi']) ?></p>
        <?php endif; ?>
    </div>

    <!-- Keterangan -->
    <?php if (!empty($detail['keterangan'])): ?>
        <div class="bg-gray-50 rounded-2xl border border-gray-100 p-5 mb-6">
            <h3 class="font-bold text-gray-900 text-sm mb-2">Keterangan</h3>
            <p class="text-sm text-gray-600"><?= nl2br(esc($detail['keterangan'])) ?></p>
        </div>
    <?php endif; ?>

    <!-- Aksi Gudang (Approval & Completion) - REMOVED AS PER REQUEST -->
    <?php if ($detail['status'] === 'selesai'): ?>
        <div class="bg-green-50 border border-green-200 rounded-2xl p-6 text-center">
            <p class="text-green-700 font-medium">Serah terima sudah diselesaikan</p>
        </div>
    <?php elseif ($detail['status'] === 'dibatalkan'): ?>
        <div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center">
            <p class="text-red-700 font-medium">Serah terima telah dibatalkan</p>
        </div>
    <?php endif; ?>

</div>