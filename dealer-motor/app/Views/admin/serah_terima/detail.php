<?= $this->include('templates/view_defaults') ?>
<?php
$transaksi = $transaksi ?? [];
$serahTerima = $serahTerima ?? null;

if (!function_exists('_rp')) {
    function _rp(float $a): string
    {
        return 'Rp ' . number_format($a, 0, ',', '.');
    }
}
if (!function_exists('_badgeStatus')) {
    function _badgeStatus(string $s): string
    {
        $m = [
            'menunggu_pembayaran' => ['label' => 'Menunggu Bayar', 'bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'],
            'pembayaran_valid' => ['label' => 'Bayar Valid', 'bg' => 'bg-blue-100', 'text' => 'text-blue-700'],
            'pdi' => ['label' => 'Cek PDI', 'bg' => 'bg-orange-100', 'text' => 'text-orange-700'],
            'siap_serah_terima' => ['label' => 'Siap ST', 'bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
            'selesai' => ['label' => 'Selesai', 'bg' => 'bg-green-100', 'text' => 'text-green-700'],
            'dibatalkan' => ['label' => 'Dibatalkan', 'bg' => 'bg-red-100', 'text' => 'text-red-700']
        ];
        $i = $m[$s] ?? ['label' => $s, 'bg' => 'bg-gray-100', 'text' => 'text-gray-700'];
        return '<span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-lg ' . $i['bg'] . ' ' . $i['text'] . '">' . esc($i['label']) . '</span>';
    }
}
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Detail Progress & Serah Terima</h1>

    <!-- Info Transaksi -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-gray-900"><?= esc($transaksi['kode_transaksi']) ?></h2>
            <?= _badgeStatus($transaksi['status_transaksi']) ?>
        </div>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><span class="text-gray-500">Customer:</span> <span class="font-medium ml-1"><?= esc($transaksi['nama_lengkap']) ?></span></div>
            <div><span class="text-gray-500">NIK:</span> <span class="font-medium ml-1"><?= esc($transaksi['nik']) ?></span></div>
            <div><span class="text-gray-500">Telepon:</span> <span class="font-medium ml-1"><?= esc($transaksi['no_telepon']) ?></span></div>
            <div><span class="text-gray-500">Alamat:</span> <span class="font-medium ml-1"><?= esc($transaksi['alamat']) ?></span></div>
        </div>
    </div>

    <!-- Info Motor -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
        <h2 class="font-bold text-gray-900 mb-3">Motor</h2>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><span class="text-gray-500">Motor:</span> <span class="font-medium ml-1"><?= esc($transaksi['nama_motor']) ?></span></div>
            <div><span class="text-gray-500">Merek:</span> <span class="font-medium ml-1"><?= esc($transaksi['merek']) ?></span></div>
            <div><span class="text-gray-500">Warna:</span> <span class="font-medium ml-1"><?= esc($transaksi['warna']) ?></span></div>
            <div><span class="text-gray-500">Tahun:</span> <span class="font-medium ml-1"><?= $transaksi['tahun'] ?></span></div>
            <div><span class="text-gray-500">Harga Motor:</span> <span class="font-bold text-primary-700 ml-1"><?= _rp((float) $transaksi['total_harga'] - (float) ($transaksi['ongkir'] ?? 0)) ?></span></div>
            <div><span class="text-gray-500">Ongkir:</span> <span class="font-bold text-purple-700 ml-1"><?= _rp((float) ($transaksi['ongkir'] ?? 0)) ?></span></div>
            <div><span class="text-gray-500">Total Transaksi:</span> <span class="font-bold text-primary-800 ml-1"><?= _rp((float) $transaksi['total_harga']) ?></span></div>
            <div><span class="text-gray-500">Pembayaran:</span> <span class="font-medium ml-1"><?= $transaksi['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing' ?></span></div>
        </div>
        
        <?php if (!empty($transaksi['bukti_bayar_ongkir'])): ?>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-semibold text-purple-700 uppercase tracking-wider">Bukti Pembayaran Ongkir:</p>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded <?= ($transaksi['status_bukti_ongkir'] ?? 'menunggu') === 'valid' ? 'bg-green-100 text-green-700' : (($transaksi['status_bukti_ongkir'] ?? 'menunggu') === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                        <?= strtoupper($transaksi['status_bukti_ongkir'] ?? 'menunggu') ?>
                    </span>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 items-start">
                    <div class="relative group max-w-xs flex-shrink-0">
                        <img src="<?= base_url($transaksi['bukti_bayar_ongkir']) ?>" alt="Bukti Ongkir" class="rounded-xl border-2 border-purple-200 shadow-sm transition group-hover:opacity-90">
                        <a href="<?= base_url($transaksi['bukti_bayar_ongkir']) ?>" target="_blank" class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                            <span class="bg-black bg-opacity-50 text-white px-3 py-1 rounded-lg text-xs font-medium">Lihat Full</span>
                        </a>
                    </div>
                    
                    <?php if (($transaksi['status_bukti_ongkir'] ?? 'menunggu') === 'menunggu'): ?>
                        <div class="flex flex-col gap-2 w-full sm:w-auto">
                            <form method="post" action="<?= base_url('/admin/serah-terima/validasi-ongkir/' . $transaksi['id']) ?>">
                                <input type="hidden" name="status" value="valid">
                                <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-green-700 transition">✓ Setujui Bukti</button>
                            </form>
                            <form method="post" action="<?= base_url('/admin/serah-terima/validasi-ongkir/' . $transaksi['id']) ?>">
                                <input type="hidden" name="status" value="ditolak">
                                <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-red-700 transition">✕ Tolak Bukti</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Progress PDI -->
    <?php if (in_array($transaksi['status_transaksi'], ['pdi', 'siap_serah_terima', 'selesai'])): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
            <h2 class="font-bold text-gray-900 mb-4">Checklist PDI (Pre-Delivery Inspection)</h2>
            <div class="space-y-3 text-sm">
                <div class="flex items-center">
                    <input type="checkbox" checked disabled class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <span class="ml-2 text-gray-700">Pengecekan fisik motor & bodi</span>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" checked disabled class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <span class="ml-2 text-gray-700">Pengecekan mesin & elektrikal</span>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" checked disabled class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <span class="ml-2 text-gray-700">Kelengkapan surat (BPKB/STNK/Faktur)</span>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" checked disabled class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <span class="ml-2 text-gray-700">Aksesoris & kunci serep</span>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-4">*PDI telah dilakukan oleh tim gudang. Motor siap untuk diserahkan.</p>
        </div>
    <?php endif; ?>

    <!-- LOGIKA SERAH TERIMA -->

    <?php if ($serahTerima): ?>
        <!-- TAMPILAN JIK JADWAL SUDAH DITETAPKAN -->
        <div class="bg-green-50 border border-green-200 rounded-2xl p-6 mb-6">
            <h3 class="font-bold text-green-800 mb-3">Jadwal Serah Terima Telah Ditetapkan</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <div><span class="text-gray-600">Tanggal:</span> <span class="font-semibold ml-1"><?= date('d F Y', strtotime($serahTerima['tanggal'])) ?></span></div>
                <div><span class="text-gray-600">Waktu:</span> <span class="font-semibold ml-1"><?= esc($serahTerima['waktu']) ?> WIB</span></div>
                <div><span class="text-gray-600">Metode:</span>
                    <span class="font-semibold ml-1 <?= $serahTerima['metode_pengambilan'] === 'diantar' ? 'text-blue-700' : 'text-purple-700' ?>">
                        <?= $serahTerima['metode_pengambilan'] === 'diantar' ? '🚚 Diantar ke Alamat Customer' : '🏪 Ambil Langsung di Showroom' ?>
                    </span>
                </div>
                <div><span class="text-gray-600">Status:</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded <?= $serahTerima['status'] === 'selesai' ? 'bg-green-100 text-green-700' : ($serahTerima['status'] === 'dibatalkan' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                        <?= ucfirst($serahTerima['status']) ?>
                    </span>
                </div>
            </div>

            <?php if ($serahTerima['metode_pengambilan'] === 'diantar'): ?>
                <div class="mt-4 bg-white p-3 rounded-lg border border-blue-100">
                    <p class="text-xs text-gray-500 font-medium">Alamat Pengantaran:</p>
                    <p class="text-sm text-gray-800 mt-1"><?= esc($transaksi['alamat']) ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($serahTerima['keterangan'])): ?>
                <p class="text-sm text-gray-600 mt-3 bg-white p-3 rounded-lg">Keterangan: <?= esc($serahTerima['keterangan']) ?></p>
            <?php endif; ?>

            <?php if (!empty($serahTerima['bukti_terima'])): ?>
                <div class="mt-4 bg-white p-4 rounded-lg border border-green-100">
                    <p class="text-xs font-semibold text-green-700 mb-2 uppercase tracking-wider">Bukti Terima dari Customer:</p>
                    <div class="relative group max-w-xs">
                        <img src="<?= base_url($serahTerima['bukti_terima']) ?>" alt="Bukti Terima" class="rounded-xl border-2 border-green-200 shadow-md transition group-hover:opacity-90">
                        <a href="<?= base_url($serahTerima['bukti_terima']) ?>" target="_blank" class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                            <span class="bg-black bg-opacity-50 text-white px-3 py-1 rounded-lg text-xs font-medium">Lihat Full</span>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- SECTION: Update Status Pengiriman (untuk metode diantar) -->
            <?php if ($serahTerima['metode_pengambilan'] === 'diantar' && $serahTerima['status'] !== 'selesai'): ?>
                <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="font-semibold text-blue-800 mb-3">Update Status Pengiriman</h4>
                    
                    <?php 
                        $buktiOngkirValid = ($transaksi['status_bukti_ongkir'] ?? 'menunggu') === 'valid';
                    ?>

                    <?php if (!$buktiOngkirValid): ?>
                        <div class="bg-amber-100 border-l-4 border-amber-500 p-3 mb-3">
                            <p class="text-xs text-amber-700 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                Update terkunci! Bukti pembayaran ongkir harus <strong>DISETUJUI</strong> terlebih dahulu.
                            </p>
                        </div>
                    <?php endif; ?>

                    <div class="flex flex-wrap gap-2">
                        <?php
                        $statuses = [
                            'menunggu' => ['label' => '⏳ Menunggu', 'color' => 'bg-gray-500'],
                            'dalam_perjalanan' => ['label' => '🚚 Perjalanan', 'color' => 'bg-orange-500'],
                            'terima' => ['label' => '✓ Diterima', 'color' => 'bg-green-600'],
                        ];
                        $currentStatus = $serahTerima['status_pengiriman'] ?? 'menunggu';
                        
                        // Definisikan urutan status
                        $statusOrder = ['menunggu' => 0, 'dalam_perjalanan' => 1, 'terima' => 2];
                        ?>
                        <?php foreach ($statuses as $val => $info): ?>
                            <?php 
                            // Cek apakah tombol harus disabled (jika mencoba mundur ke status sebelumnya ATAU bukti ongkir tidak valid)
                            $isDisabled = ($statusOrder[$currentStatus] > $statusOrder[$val]) || !$buktiOngkirValid;
                            ?>
                            <form method="post" action="<?= base_url('/admin/serah-terima/update-status-pengiriman/' . $transaksi['id']) ?>">
                                <input type="hidden" name="status_pengiriman" value="<?= $val ?>">
                                <button type="submit" 
                                    <?= $isDisabled ? 'disabled' : '' ?>
                                    class="px-4 py-2 rounded-lg text-xs font-bold transition <?= $currentStatus === $val ? $info['color'] . ' text-white ring-2 ring-offset-1 ring-blue-400' : ($isDisabled ? 'bg-gray-200 text-gray-400 cursor-not-allowed' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50') ?>"
                                    title="<?= $isDisabled ? ($buktiOngkirValid ? 'Status tidak bisa diubah mundur' : 'Bukti ongkir belum valid') : '' ?>">
                                    <?= $info['label'] ?>
                                </button>
                            </form>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($currentStatus !== 'menunggu' && $buktiOngkirValid): ?>
                        <p class="text-xs text-blue-600 mt-3 italic">💡 Status pengiriman hanya bisa maju, tidak bisa mundur. Status saat ini: <strong><?= ucfirst(str_replace('_', ' ', $currentStatus)) ?></strong></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- SECTION: Tombol Pesanan Selesai -->
            <?php if ($serahTerima['status'] !== 'selesai' && $transaksi['status_transaksi'] !== 'selesai'): ?>
                <div class="mt-4 bg-emerald-50 border border-emerald-200 rounded-lg p-4">
                    <h4 class="font-semibold text-emerald-800 mb-3">Tandai Pesanan Sebagai Selesai</h4>
                    
                    <?php 
                    $canComplete = true;
                    $reason = "";
                    if ($serahTerima['metode_pengambilan'] === 'diantar' && ($serahTerima['status_pengiriman'] ?? 'menunggu') !== 'terima') {
                        $canComplete = false;
                        $reason = "Pengiriman harus berstatus 'Diterima' sebelum pesanan dapat diselesaikan.";
                    }
                    ?>

                    <?php if ($canComplete): ?>
                        <p class="text-sm text-emerald-700 mb-3">Klik tombol di bawah untuk menyelesaikan pesanan dan mencatat revenue.</p>
                        <form method="post" action="<?= base_url('/admin/serah-terima/mark-complete/' . $transaksi['id']) ?>" onsubmit="return confirm('Apakah Anda yakin ingin menyelesaikan pesanan ini? Revenue akan langsung tercatat.');">
                            <button type="submit" class="bg-emerald-600 text-white px-6 py-3 rounded-xl text-sm font-semibold hover:bg-emerald-700 transition shadow-md">✓ Pesanan Selesai - Catat Revenue</button>
                        </form>
                    <?php else: ?>
                        <div class="bg-amber-100 border-l-4 border-amber-500 p-3">
                            <p class="text-sm text-amber-700 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                <?= $reason ?>
                            </p>
                        </div>
                        <button disabled class="mt-3 bg-gray-300 text-gray-500 px-6 py-3 rounded-xl text-sm font-semibold cursor-not-allowed">✓ Pesanan Selesai (Terkunci)</button>
                    <?php endif; ?>
                </div>
            <?php elseif ($transaksi['status_transaksi'] === 'selesai'): ?>
                <div class="mt-4 bg-green-50 border border-green-200 rounded-lg p-4">
                    <p class="text-sm text-green-700 font-semibold">✓ Pesanan telah diselesaikan dan revenue telah tercatat.</p>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif ($transaksi['status_transaksi'] === 'siap_serah_terima' && $transaksi['metode_pembelian'] === 'offline'): ?>
        <!-- FORM INPUT JADWAL SERAH TERIMA -->
        <div class="bg-purple-50 border border-purple-200 rounded-2xl p-6 mb-6">
            <h3 class="font-bold text-purple-800 mb-4">Input Jadwal Serah Terima (Offline)</h3>
            <form method="post" action="<?= base_url('/admin/serah-terima/input/' . $transaksi['id']) ?>" id="formSerahTerima">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" required min="<?= date('Y-m-d') ?>" class="w-full px-4 py-3 border border-purple-300 rounded-xl text-sm bg-white focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Waktu</label>
                        <input type="time" name="waktu" required class="w-full px-4 py-3 border border-purple-300 rounded-xl text-sm bg-white focus:ring-purple-500 focus:border-purple-500">
                    </div>
                </div>

                <!-- TAMBAHAN: Opsi Metode Pengambilan -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Metode Serah Terima</label>
                    <select name="metode_pengambilan" id="metode_pengambilan" required class="w-full px-4 py-3 border border-purple-300 rounded-xl text-sm bg-white focus:ring-purple-500 focus:border-purple-500">
                        <option value="diambil">🏪 Pengambilan Langsung di Showroom</option>
                        <option value="diantar">🚚 Pengantaran oleh Showroom</option>
                    </select>
                </div>

                <!-- TAMBAHAN: Info Alamat jika memilih Diantar -->
                <div id="infoPengantaran" class="hidden bg-white border border-blue-200 p-4 rounded-xl mb-4">
                    <p class="text-xs text-blue-600 font-semibold mb-1">Motor akan diantar ke alamat berikut:</p>
                    <p class="text-sm text-gray-800"><?= esc($transaksi['alamat']) ?: 'Alamat customer belum diisi.' ?></p>
                </div>

                <button type="submit" class="w-full sm:w-auto bg-purple-600 text-white px-6 py-3 rounded-xl text-sm font-semibold hover:bg-purple-700 transition">Simpan Jadwal Serah Terima</button>
            </form>
        </div>

        <script>
            // Script sederhana untuk toggle info alamat
            document.getElementById('metode_pengambilan').addEventListener('change', function() {
                const infoPengantaran = document.getElementById('infoPengantaran');
                if (this.value === 'diantar') {
                    infoPengantaran.classList.remove('hidden');
                } else {
                    infoPengantaran.classList.add('hidden');
                }
            });
        </script>

    <?php elseif ($transaksi['status_transaksi'] === 'siap_serah_terima'): ?>
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 mb-6 text-center">
            <p class="text-yellow-700 font-medium">Motor siap diserahkan. Menunggu jadwal serah terima dari customer / pengaturan admin.</p>
        </div>
    <?php endif; ?>

</div>
