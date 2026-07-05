<?= $this->include('templates/view_defaults') ?>
<?php
$transaksi = $transaksi ?? [];
$pembayaranCash = $pembayaranCash ?? [];
$pembayaranLeasing = $pembayaranLeasing ?? [];
$userLevel = session()->get('level'); // 1 = Admin, 3 = Customer

if (!function_exists('_rp')) {
    function _rp(float $a): string
    {
        return 'Rp ' . number_format($a, 0, ',', '.');
    }
}
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
        <?php if ($userLevel == 1): ?>
            <a href="<?= base_url('/admin/pembayaran') ?>" class="hover:text-gray-600">Pembayaran</a>
        <?php else: ?>
            <a href="<?= base_url('/customer/transaksi') ?>" class="hover:text-gray-600">Transaksi Saya</a>
        <?php endif; ?>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-700 font-medium"><?= esc($transaksi['kode_transaksi']) ?></span>
    </nav>

    <!-- Info Transaksi -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
        <h2 class="font-bold text-gray-900 mb-4">Info Transaksi</h2>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><span class="text-gray-500">Customer:</span> <span class="font-medium ml-1"><?= esc($transaksi['nama_lengkap']) ?></span></div>
            <div><span class="text-gray-500">NIK:</span> <span class="font-medium ml-1"><?= esc($transaksi['nik']) ?></span></div>
            <div><span class="text-gray-500">Motor:</span> <span class="font-medium ml-1"><?= esc($transaksi['nama_motor']) ?></span></div>
            <?php if (!empty($transaksi['warna'])): ?>
                <div><span class="text-gray-500">Warna:</span> <span class="font-medium ml-1 px-3 py-1 bg-gray-100 rounded-lg"><?= esc($transaksi['warna']) ?></span></div>
            <?php endif; ?>
            <div><span class="text-gray-500">Total:</span> <span class="font-bold text-primary-700 ml-1"><?= _rp((float) $transaksi['total_harga']) ?></span></div>
            <div><span class="text-gray-500">Tipe:</span> <span class="font-medium ml-1"><?= $transaksi['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing' ?></span></div>
            <div><span class="text-gray-500">Metode:</span> <span class="font-medium ml-1"><?= $transaksi['metode_pembelian'] === 'online' ? 'Online' : 'Offline' ?></span></div>

            <!-- TAMBAHAN: Tampilkan Bank Tujuan untuk Admin -->
            <?php if (!empty($transaksi['metode_bayar']) && $transaksi['metode_bayar'] !== 'Offline'): ?>
                <div class="col-span-2"><span class="text-gray-500">Bayar Via:</span> <span class="font-bold ml-1 text-blue-700">Transfer <?= esc($transaksi['metode_bayar']) ?></span></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bukti Transfer Jika Sudah Ada -->
    <?php
    $buktiFile = $transaksi['tipe_pembayaran'] === 'cash'
        ? ($pembayaranCash['bukti_transfer'] ?? null)
        : ($pembayaranLeasing['bukti_transfer'] ?? null);
    ?>
    <?php if ($buktiFile && file_exists(FCPATH . $buktiFile)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
            <h2 class="font-bold text-gray-900 mb-4">Bukti Transfer</h2>
            <img src="<?= base_url($buktiFile) ?>" alt="Bukti Transfer" class="max-w-md rounded-xl shadow">
        </div>
    <?php endif; ?>

    <!-- ============================================== -->
    <!-- LOGIKA TAMPILAN BERDASARKAN ROLE & STATUS      -->
    <!-- ============================================== -->

    <?php if ($userLevel == 3 && $transaksi['status_transaksi'] === 'menunggu_pembayaran' && $transaksi['metode_pembelian'] === 'online'): ?>

        <!-- TAMPILAN UNTUK CUSTOMER: 2 Langkah Pembayaran -->

        <?php if ($transaksi['tipe_pembayaran'] === 'cash'): ?>
            <!-- Pembayaran CASH ONLINE -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 mb-4 text-center">
                <p class="text-yellow-800 font-medium text-sm">Silakan lakukan pembayaran full ke rekening di bawah ini:</p>
                <p class="text-xl font-extrabold text-yellow-900 mt-1"><?= _rp((float) $transaksi['total_harga']) ?></p>
            </div>

            <!-- SATU FORM UNTUK LANGKAH 1 & 2 -->
            <form action="<?= base_url('/customer/bayar/' . $transaksi['id']) ?>" method="post" enctype="multipart/form-data" id="formPembayaranCash">
                <?= csrf_field() ?>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
                    <h2 class="font-bold text-gray-900 mb-4">Langkah 1: Pilih Rekening Tujuan</h2>
                    <div class="space-y-3">
                        <label class="block cursor-pointer">
                            <input type="radio" name="metode_bayar" value="BCA" class="peer hidden" checked onchange="showUploadForm('step2_cash')">
                            <div class="peer-checked:border-primary-500 peer-checked:bg-primary-50 border-2 border-gray-200 rounded-xl p-4 transition-all">
                                <p class="font-bold text-gray-900">Bank BCA</p>
                                <p class="text-sm text-gray-600">1234567890 a.n. PT MotorHub</p>
                            </div>
                        </label>
                        <label class="block cursor-pointer">
                            <input type="radio" name="metode_bayar" value="Mandiri" class="peer hidden" onchange="showUploadForm('step2_cash')">
                            <div class="peer-checked:border-primary-500 peer-checked:bg-primary-50 border-2 border-gray-200 rounded-xl p-4 transition-all">
                                <p class="font-bold text-gray-900">Bank Mandiri</p>
                                <p class="text-sm text-gray-600">0987654321 a.n. PT MotorHub</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div id="step2_cash" class="hidden">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
                        <h2 class="font-bold text-gray-900 mb-4">Langkah 2: Unggah Bukti Pembayaran</h2>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Transfer (JPG/PNG/PDF)</label>
                            <input type="file" name="bukti_transfer" accept="image/*,.pdf" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer border border-gray-200 rounded-lg p-2">
                        </div>
                        <button type="submit" class="w-full bg-primary-600 text-white py-3 rounded-xl font-semibold hover:bg-primary-700 transition">Kirim Bukti Pembayaran</button>
                    </div>
                </div>
            </form>

        <?php elseif ($transaksi['tipe_pembayaran'] === 'leasing'): ?>
            <!-- Pembayaran LEASING ONLINE (DP) -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 mb-4 text-center">
                <p class="text-yellow-800 font-medium text-sm">Silakan lakukan pembayaran DP ke rekening di bawah ini:</p>
                <p class="text-xl font-extrabold text-yellow-900 mt-1"><?= _rp((float) ($pembayaranLeasing['dp'] ?? 0)) ?></p>
            </div>

            <form action="<?= base_url('/customer/bayar/' . $transaksi['id']) ?>" method="post" enctype="multipart/form-data" id="formPembayaranLeasing">
                <?= csrf_field() ?>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
                    <h2 class="font-bold text-gray-900 mb-4">Langkah 1: Pilih Rekening Tujuan</h2>
                    <div class="space-y-3">
                        <label class="block cursor-pointer">
                            <input type="radio" name="metode_bayar" value="BCA" class="peer hidden" checked onchange="showUploadForm('step2_leasing')">
                            <div class="peer-checked:border-primary-500 peer-checked:bg-primary-50 border-2 border-gray-200 rounded-xl p-4 transition-all">
                                <p class="font-bold text-gray-900">Bank BCA</p>
                                <p class="text-sm text-gray-600">1234567890 a.n. PT MotorHub</p>
                            </div>
                        </label>
                        <label class="block cursor-pointer">
                            <input type="radio" name="metode_bayar" value="Mandiri" class="peer hidden" onchange="showUploadForm('step2_leasing')">
                            <div class="peer-checked:border-primary-500 peer-checked:bg-primary-50 border-2 border-gray-200 rounded-xl p-4 transition-all">
                                <p class="font-bold text-gray-900">Bank Mandiri</p>
                                <p class="text-sm text-gray-600">0987654321 a.n. PT MotorHub</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div id="step2_leasing" class="hidden">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
                        <h2 class="font-bold text-gray-900 mb-4">Langkah 2: Unggah Bukti DP</h2>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Transfer DP</label>
                            <input type="file" name="bukti_transfer" accept="image/*,.pdf" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer border border-gray-200 rounded-lg p-2">
                        </div>
                        <button type="submit" class="w-full bg-primary-600 text-white py-3 rounded-xl font-semibold hover:bg-primary-700 transition">Kirim Bukti DP</button>
                    </div>
                </div>
            </form>
        <?php endif; ?>

        <script>
            function showUploadForm(elementId) {
                document.getElementById(elementId).classList.remove('hidden');
            }
        </script>

    <?php elseif ($userLevel == 1): ?>

        <!-- TAMPILAN UNTUK ADMIN -->

        <?php if ($transaksi['tipe_pembayaran'] === 'cash' && $transaksi['metode_pembelian'] === 'online' && $transaksi['status_transaksi'] === 'menunggu_pembayaran'): ?>
            <div class="bg-white rounded-2xl border border-gray-100 p-6 flex flex-col sm:flex-row gap-3">
                <form method="post" action="<?= base_url('/admin/pembayaran/validasi-cash/' . $transaksi['id']) ?>" class="flex-1">
                    <input type="hidden" name="aksi" value="valid">
                    <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition">Validasi Cash</button>
                </form>
                <form method="post" action="<?= base_url('/admin/pembayaran/validasi-cash/' . $transaksi['id']) ?>" class="flex-1" onsubmit="return confirm('Tolak pembayaran ini?')">
                    <input type="hidden" name="aksi" value="tolak">
                    <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-red-700 transition">Tolak</button>
                </form>
            </div>

        <?php elseif ($transaksi['tipe_pembayaran'] === 'leasing' && $transaksi['status_transaksi'] === 'menunggu_pembayaran'): ?>
            <?php if (!empty($pembayaranLeasing)): ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
                    <h2 class="font-bold text-gray-900 mb-3">Detail Leasing</h2>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div><span class="text-gray-500">Leasing:</span> <span class="font-medium"><?= esc($pembayaranLeasing['nama_leasing']) ?></span></div>
                        <div><span class="text-gray-500">Tenor:</span> <span class="font-medium"><?= $pembayaranLeasing['tenor'] ?> Bulan</span></div>
                        <div><span class="text-gray-500">DP:</span> <span class="font-medium"><?= _rp((float) $pembayaranLeasing['dp']) ?></span></div>
                        <div><span class="text-gray-500">Cicilan:</span> <span class="font-medium"><?= _rp((float) $pembayaranLeasing['cicilan_per_bulan']) ?>/bln</span></div>
                        <div><span class="text-gray-500">Biaya Tambahan:</span> <span class="font-medium"><?= _rp((float) ($pembayaranLeasing['biaya_tambahan_per_bulan'] ?? 0)) ?>/bln</span></div>
                        <div><span class="text-gray-500">Denda Telat:</span> <span class="font-medium text-red-600"><?= _rp((float) ($pembayaranLeasing['denda_telat'] ?? 0)) ?></span></div>
                        <div class="col-span-2 mt-1 p-2 bg-primary-50 rounded-lg"><span class="text-gray-500">Total Biaya Leasing:</span> <span class="font-bold text-primary-700"><?= _rp((float) ($pembayaranLeasing['total_biaya_leasing'] ?? 0)) ?></span></div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 mb-4 text-center">
                <p class="text-yellow-800 font-medium text-sm">Pengajuan Leasing membutuhkan persetujuan Admin.</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-6 flex flex-col sm:flex-row gap-3">
                <form method="post" action="<?= base_url('/admin/pembayaran/setujui-leasing/' . $transaksi['id']) ?>" class="flex-1">
                    <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition">Setujui Leasing</button>
                </form>
                <form method="post" action="<?= base_url('/admin/pembayaran/tolak-leasing/' . $transaksi['id']) ?>" class="flex-1" onsubmit="return confirm('Tolak leasing ini?')">
                    <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-red-700 transition">Tolak Leasing</button>
                </form>
            </div>

        <?php elseif ($transaksi['tipe_pembayaran'] === 'cash' && $transaksi['metode_pembelian'] === 'offline'): ?>
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 text-center">
                <p class="text-blue-700 font-medium">Transaksi Cash offline — pembayaran sudah divalidasi langsung saat pembuatan.</p>
            </div>

        <?php elseif ($transaksi['status_transaksi'] === 'pembayaran_valid'): ?>
            <div class="bg-green-50 border border-green-200 rounded-2xl p-6 text-center">
                <p class="text-green-700 font-medium">Transaksi ini sudah divalidasi dan pembayaran telah disetujui.</p>
            </div>
        <?php endif; ?>

    <?php endif; ?>

</div>