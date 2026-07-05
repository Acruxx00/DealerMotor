<?= $this->include('templates/view_defaults') ?>

<?php
$transaksi         = $transaksi ?? [];
$pembayaranCash    = $pembayaranCash ?? [];
$pembayaranLeasing = $pembayaranLeasing ?? [];
$pdiData           = $pdiData ?? [];
$serahTerimaData   = $serahTerimaData ?? [];

// Ambil bukti transfer dan status pembayaran dari salah satu model pembayaran
$buktiTersedia = ($transaksi['tipe_pembayaran'] === 'cash') 
    ? ($pembayaranCash['bukti_transfer'] ?? null) 
    : ($pembayaranLeasing['bukti_transfer'] ?? null);

// Ambil status pembayaran untuk mengecek apakah ditolak
$statusPembayaran = ($transaksi['tipe_pembayaran'] === 'cash') 
    ? ($pembayaranCash['status'] ?? null) 
    : ($pembayaranLeasing['status_leasing'] ?? null);

// Cek apakah pembayaran ditolak
$pembayaranDitolak = ($statusPembayaran === 'tolak' || $statusPembayaran === 'ditolak');

if (!function_exists('_badgeStatus')) {
    function _badgeStatus(string $status, $buktiTersedia = null, $serahTerimaData = null): string
    {
        // JIKA STATUS SIAP SERAH TERIMA & JADWAL SUDAH DIISI CUSTOMER
        if ($status === 'siap_serah_terima' && !empty($serahTerimaData)) {
            return '<span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-lg bg-green-100 text-green-700">Motor Anda Sudah Siap</span>';
        }

        // Jika status masih menunggu_pembayaran tapi bukti sudah diupload, tampilkan "Menunggu Validasi"
        if ($status === 'menunggu_pembayaran' && $buktiTersedia) {
            // Ambil status pembayaran global untuk mengecek penolakan
            global $pembayaranDitolak;
            if ($pembayaranDitolak) {
                return '<span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-lg bg-red-100 text-red-700">Pembayaran Ditolak</span>';
            }
            return '<span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-lg bg-blue-100 text-blue-700">Menunggu Validasi</span>';
        }

        $map = [
            'menunggu_pembayaran' => ['label' => 'Menunggu Bayar',   'bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'],
            'pembayaran_valid'    => ['label' => 'Pembayaran Valid',  'bg' => 'bg-blue-100',   'text' => 'text-blue-700'],
            'pdi'                 => ['label' => 'PDI',               'bg' => 'bg-orange-100', 'text' => 'text-orange-700'],
            'siap_serah_terima'   => ['label' => 'Siap Serah Terima', 'bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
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

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-sm text-gray-400 mb-8">
        <a href="<?= base_url('/customer/transaksi') ?>" class="hover:text-gray-600 transition">Transaksi Saya</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-700 font-medium"><?= esc($transaksi['kode_transaksi']) ?></span>
    </nav>

    <!-- Status Bar -->
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-xs text-gray-400 mb-1"><?= esc($transaksi['kode_transaksi']) ?></p>
                <h1 class="text-xl font-bold text-gray-900"><?= esc($transaksi['nama_motor']) ?></h1>
            </div>
            <?= _badgeStatus($transaksi['status_transaksi'], $buktiTersedia, $serahTerimaData) ?>
        </div>
    </div>

    <!-- Info Motor & Harga -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-900 text-sm mb-3">Informasi Motor</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Motor</span><span class="font-medium"><?= esc($transaksi['nama_motor']) ?></span></div>
                <div class="flex justify-between"><span class="text-gray-500">Merek</span><span class="font-medium"><?= esc($transaksi['merek']) ?></span></div>
                <div class="flex justify-between"><span class="text-gray-500">Warna</span><span class="font-medium text-primary-600"><?= esc($transaksi['warna'] ?: '-') ?></span></div>
                <div class="flex justify-between"><span class="text-gray-500">Tahun</span><span class="font-medium"><?= $transaksi['tahun'] ?></span></div>
                <div class="flex justify-between"><span class="text-gray-500">Pembayaran</span><span class="font-medium"><?= $transaksi['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing' ?></span></div>
                <div class="flex justify-between"><span class="text-gray-500">Metode</span><span class="font-medium"><?= $transaksi['metode_pembelian'] === 'online' ? 'Online' : 'Offline' ?></span></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-900 text-sm mb-3">Rincian Harga</h3>
            <div class="space-y-2 text-sm">
                <?php 
                    $ongkir = (float) ($transaksi['ongkir'] ?? 0);
                    $hargaMotor = (float) $transaksi['total_harga'] - $ongkir;
                ?>
                <div class="flex justify-between"><span class="text-gray-500">Harga OTR</span><span class="font-medium"><?= _rp($hargaMotor) ?></span></div>
                
                <?php if ($ongkir > 0): ?>
                    <div class="flex justify-between"><span class="text-gray-500">Ongkos Kirim</span><span class="font-medium"><?= _rp($ongkir) ?></span></div>
                <?php endif; ?>

                <?php if ($transaksi['tipe_pembayaran'] === 'leasing' && !empty($pembayaranLeasing)): ?>
                    <div class="flex justify-between"><span class="text-gray-500">DP</span><span class="font-medium"><?= _rp((float) $pembayaranLeasing['dp']) ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Tenor</span><span class="font-medium"><?= $pembayaranLeasing['tenor'] ?> Bulan</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Cicilan/Bulan</span><span class="font-medium text-blue-600"><?= _rp((float) $pembayaranLeasing['cicilan_per_bulan']) ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Leasing</span><span class="font-medium"><?= esc($pembayaranLeasing['nama_leasing']) ?></span></div>
                <?php endif; ?>
                <hr class="my-2">
                <div class="flex justify-between font-bold text-base"><span>Total</span><span class="text-primary-700"><?= _rp((float) $transaksi['total_harga']) ?></span></div>
            </div>
        </div>
    </div>

    <!-- BLOK: PEMBAYARAN -->
    <?php if ($transaksi['status_transaksi'] === 'menunggu_pembayaran' && $transaksi['metode_pembelian'] === 'online'): ?>
        
        <?php if (!$buktiTersedia || $pembayaranDitolak): ?>
            <!-- JIKA BELUM UPLOAD BUKTI ATAU PEMBAYARAN DITOLAK -->
            <div class="<?= $pembayaranDitolak ? 'bg-red-50 border-red-200' : 'bg-yellow-50 border-yellow-200' ?> border rounded-2xl p-6 mb-6" id="paymentSection">
                <div id="paymentPrompt" class="text-center">
                    <h3 class="font-bold <?= $pembayaranDitolak ? 'text-red-800' : 'text-yellow-800' ?> mb-2"><?= $pembayaranDitolak ? 'Upload Ulang Bukti Pembayaran' : 'Selesaikan Pembayaran' ?></h3>
                    <p class="text-sm <?= $pembayaranDitolak ? 'text-red-700' : 'text-yellow-700' ?> mb-4"><?= $pembayaranDitolak ? 'Bukti pembayaran Anda ditolak oleh admin. Silakan upload bukti pembayaran yang benar.' : 'Silakan transfer ke rekening resmi kami dan upload buktinya.' ?></p>
                    <button onclick="showPaymentForm()" class="<?= $pembayaranDitolak ? 'bg-red-600 hover:bg-red-700' : 'bg-yellow-600 hover:bg-yellow-700' ?> text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition">
                        Ke Halaman Pembayaran
                    </button>
                </div>

                <div id="paymentForm" class="hidden">
                    <h3 class="font-bold <?= $pembayaranDitolak ? 'text-red-800' : 'text-yellow-800' ?> mb-4 text-center">Form Pembayaran</h3>
                    <form action="<?= base_url('/customer/bayar/' . $transaksi['id']) ?>" method="post" enctype="multipart/form-data">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <label class="block cursor-pointer">
                                <input type="radio" name="metode_bayar" value="BCA" class="peer hidden" checked>
                                <div class="peer-checked:<?= $pembayaranDitolak ? 'border-red-600 bg-red-100' : 'border-yellow-600 bg-yellow-100' ?> border-2 border-gray-200 rounded-xl p-4 transition-all bg-white">
                                    <p class="font-bold text-gray-900">Bank BCA</p>
                                    <p class="text-xs text-gray-600">1234567890 a.n. PT MotorHub</p>
                                </div>
                            </label>
                            <label class="block cursor-pointer">
                                <input type="radio" name="metode_bayar" value="Mandiri" class="peer hidden">
                                <div class="peer-checked:<?= $pembayaranDitolak ? 'border-red-600 bg-red-100' : 'border-yellow-600 bg-yellow-100' ?> border-2 border-gray-200 rounded-xl p-4 transition-all bg-white">
                                    <p class="font-bold text-gray-900">Bank Mandiri</p>
                                    <p class="text-xs text-gray-600">0987654321 a.n. PT MotorHub</p>
                                </div>
                            </label>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-semibold <?= $pembayaranDitolak ? 'text-red-700' : 'text-yellow-700' ?> mb-1 uppercase">Upload Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" accept="image/*" required 
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold <?= $pembayaranDitolak ? 'file:bg-red-600 hover:file:bg-red-700' : 'file:bg-yellow-600 hover:file:bg-yellow-700' ?> file:text-white border <?= $pembayaranDitolak ? 'border-red-300' : 'border-yellow-300' ?> rounded-xl p-2 bg-white">
                        </div>

                        <div class="flex gap-2">
                            <button type="button" onclick="hidePaymentForm()" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-300 transition">Batal</button>
                            <button type="submit" class="flex-2 <?= $pembayaranDitolak ? 'bg-red-600 hover:bg-red-700' : 'bg-yellow-600 hover:bg-yellow-700' ?> text-white py-3 px-8 rounded-xl font-semibold transition">Kirim Bukti Pembayaran</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- JIKA SUDAH UPLOAD BUKTI (MENUNGGU VALIDASI) -->
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-blue-800">Bukti Pembayaran Terkirim</h3>
                        <p class="text-sm text-blue-700">Pembayaran Anda sedang divalidasi oleh admin. Mohon tunggu informasi selanjutnya.</p>
                    </div>
                </div>
                
                <div class="mt-4">
                    <p class="text-xs font-semibold text-blue-700 mb-2 uppercase tracking-wider">Bukti Transfer Anda:</p>
                    <div class="relative group max-w-xs">
                        <img src="<?= base_url($buktiTersedia) ?>" alt="Bukti Transfer" class="rounded-xl border-2 border-blue-200 shadow-md transition group-hover:opacity-90">
                        <a href="<?= base_url($buktiTersedia) ?>" target="_blank" class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                            <span class="bg-black bg-opacity-50 text-white px-3 py-1 rounded-lg text-xs font-medium">Lihat Full</span>
                        </a>
                    </div>
                    <?php if (!empty($transaksi['metode_bayar']) && $transaksi['metode_bayar'] !== 'Offline'): ?>
                        <p class="text-xs text-blue-600 mt-2 font-medium">Bank Tujuan: <span class="font-bold"><?= esc($transaksi['metode_bayar']) ?></span></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <script>
            function showPaymentForm() {
                document.getElementById('paymentPrompt').classList.add('hidden');
                document.getElementById('paymentForm').classList.remove('hidden');
            }
            function hidePaymentForm() {
                document.getElementById('paymentPrompt').classList.remove('hidden');
                document.getElementById('paymentForm').classList.add('hidden');
            }
        </script>
    <?php endif; ?>

    <!-- BLOK: STATUS PDI -->
    <?php if (!empty($pdiData)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
            <h3 class="font-semibold text-gray-900 text-sm mb-3">Status PDI (Pre-Delivery Inspection)</h3>
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500">Status</span>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg
                    <?= $pdiData['status'] === 'menunggu' ? 'bg-yellow-100 text-yellow-700' : ($pdiData['status'] === 'lulus' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') ?>">
                    <?= ucfirst($pdiData['status']) ?>
                </span>
            </div>
            <?php if (!empty($pdiData['catatan'])): ?>
                <p class="text-xs text-gray-500 mt-2">Catatan: <?= esc($pdiData['catatan']) ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- BLOK: PILIH JADWAL SERAH TERIMA -->
    <?php 
        $buktiOngkirDitolak = ($transaksi['status_bukti_ongkir'] ?? 'menunggu') === 'ditolak';
    ?>
    <?php if ($transaksi['status_transaksi'] === 'siap_serah_terima' && (empty($serahTerimaData) || $buktiOngkirDitolak)): ?>
        <?php if ($buktiOngkirDitolak): ?>
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6 mb-6">
                <div class="flex items-start space-x-3">
                    <svg class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>
                        <h3 class="font-bold text-red-800">Bukti Pembayaran Ongkir Ditolak</h3>
                        <p class="text-sm text-red-700 mt-1">Maaf, bukti pembayaran ongkos kirim Anda ditolak oleh admin. Silakan periksa kembali dan upload bukti pembayaran yang valid.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div class="bg-purple-50 border border-purple-200 rounded-2xl p-6 mb-6">
            <div class="flex items-start space-x-3 mb-4">
                <svg class="w-6 h-6 text-purple-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <div>
                    <h3 class="font-bold text-purple-800">Atur Jadwal Serah Terima</h3>
                    <p class="text-sm text-purple-700 mt-1">Motor sudah siap! Silakan tentukan waktu dan cara pengambilan motor Anda.</p>
                </div>
            </div>

            <form method="post" action="<?= base_url('/customer/tanggal-serah/' . $transaksi['id']) ?>" enctype="multipart/form-data">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-purple-700 mb-1 uppercase tracking-wider">Tanggal</label>
                        <input type="date" name="tanggal" 
                            min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                            required
                            class="w-full px-4 py-3 border border-purple-300 rounded-xl text-sm bg-white focus:ring-purple-500 focus:border-purple-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-purple-700 mb-1 uppercase tracking-wider">Waktu Pengambilan</label>
                        <input type="time" name="waktu" 
                            min="08:00" max="17:00"
                            required
                            class="w-full px-4 py-3 border border-purple-300 rounded-xl text-sm bg-white focus:ring-purple-500 focus:border-purple-500">
                        <p class="text-[10px] text-gray-500 mt-1">*Showroom buka jam 08:00 - 17:00 WIB</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-purple-700 mb-1 uppercase tracking-wider">Metode Pengambilan</label>
                    <select name="metode_pengambilan" id="metode_pengambilan" required class="w-full px-4 py-3 border border-purple-300 rounded-xl text-sm bg-white focus:ring-purple-500 focus:border-purple-500">
                        <option value="diambil">🏪 Ambil di Showroom</option>
                        <option value="diantar">🚚 Diantar ke Alamat</option>
                    </select>
                </div>

                <div id="infoAlamat" class="hidden bg-white border border-purple-100 p-4 rounded-xl mb-4">
                    <div class="flex justify-between items-center mb-2 pb-2 border-b border-purple-50">
                        <p class="text-xs text-gray-500 font-medium">Motor akan dikirim ke alamat Anda:</p>
                        <span class="text-xs font-bold text-purple-700">Ongkir: Rp 100.000</span>
                    </div>
                    <p class="text-sm text-gray-800 font-semibold"><?= esc($transaksi['alamat']) ?></p>
                    <p class="text-xs text-gray-600">
                        Kel. <?= esc($transaksi['kelurahan'] ?? '-') ?>, Kec. <?= esc($transaksi['kecamatan'] ?? '-') ?><br>
                        <?= esc($transaksi['kabupaten'] ?? '-') ?>, <?= esc($transaksi['provinsi'] ?? '-') ?>, <?= esc($transaksi['kode_pos'] ?? '-') ?>
                    </p>
                    <p class="text-[10px] text-purple-600 mt-2 italic">*Ongkos kirim akan ditambahkan ke total pembayaran Anda.</p>
                    
                    <div class="mt-4 pt-4 border-t border-purple-50">
                        <label class="block text-xs font-semibold text-purple-700 mb-2 uppercase tracking-wider"><?= $buktiOngkirDitolak ? 'Upload Ulang Bukti Pembayaran Ongkir' : 'Upload Bukti Pembayaran Ongkir' ?></label>
                        <input type="file" name="bukti_bayar_ongkir" id="input_bukti_ongkir" accept="image/*"
                            <?= $buktiOngkirDitolak ? 'required' : '' ?>
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-600 hover:file:bg-purple-700 file:text-white border border-purple-300 rounded-xl p-2 bg-white">
                        <p class="text-[10px] text-gray-500 mt-1">*Transfer ke Rekening Resmi (BCA/Mandiri) sebesar Rp 100.000</p>
                        <?php if ($buktiOngkirDitolak && !empty($transaksi['bukti_bayar_ongkir'])): ?>
                            <div class="mt-2">
                                <p class="text-[10px] text-red-600 mb-1">Bukti sebelumnya yang ditolak:</p>
                                <img src="<?= base_url($transaksi['bukti_bayar_ongkir']) ?>" class="w-20 h-20 object-cover rounded-lg border border-red-200 opacity-50">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" class="w-full bg-purple-600 text-white px-6 py-3 rounded-xl text-sm font-semibold hover:bg-purple-700 transition shadow-lg shadow-purple-200">
                    Simpan Jadwal Serah Terima
                </button>
            </form>
        </div>

        <script>
            // Validasi untuk menonaktifkan pemilihan tanggal hari Minggu
            const tanggalInput = document.querySelector('input[name="tanggal"]');
            
            if (tanggalInput) {
                // Set atribut untuk memvalidasi tanggal yang dipilih
                tanggalInput.addEventListener('change', function() {
                    const selectedDate = new Date(this.value);
                    const dayOfWeek = selectedDate.getDay();
                    
                    // 0 = Minggu, jadi jika dayOfWeek === 0, tampilkan pesan error
                    if (dayOfWeek === 0) {
                        alert('Maaf, showroom kami tutup pada hari Minggu. Silakan pilih hari lain.');
                        this.value = '';
                    }
                });
            }
            
            document.getElementById('metode_pengambilan').addEventListener('change', function() {
                const infoAlamat = document.getElementById('infoAlamat');
                const inputBukti = document.getElementById('input_bukti_ongkir');
                if (this.value === 'diantar') {
                    infoAlamat.classList.remove('hidden');
                    inputBukti.setAttribute('required', 'required');
                } else {
                    infoAlamat.classList.add('hidden');
                    inputBukti.removeAttribute('required');
                }
            });
        </script>
    <?php endif; ?>

    <!-- BLOK: INFO JADWAL TERDAFTAR -->
    <?php if (!empty($serahTerimaData) && !$buktiOngkirDitolak): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
            <h3 class="font-semibold text-gray-900 text-sm mb-3">Detail Jadwal Serah Terima</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-gray-50 pb-2"><span class="text-gray-500">Tanggal</span><span class="font-medium"><?= date('d F Y', strtotime($serahTerimaData['tanggal'])) ?></span></div>
                <div class="flex justify-between border-b border-gray-50 pb-2"><span class="text-gray-500">Waktu</span><span class="font-medium"><?= esc($serahTerimaData['waktu']) ?> WIB</span></div>
                <div class="flex justify-between border-b border-gray-50 pb-2"><span class="text-gray-500">Metode</span>
                    <span class="font-medium text-purple-700">
                        <?= $serahTerimaData['metode_pengambilan'] === 'diantar' ? '🚚 Diantar ke Alamat' : '🏪 Ambil di Showroom' ?>
                    </span>
                </div>
                <div class="flex justify-between"><span class="text-gray-500">Status Serah Terima</span>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-lg
                        <?= $serahTerimaData['status'] === 'menunggu' ? 'bg-yellow-100 text-yellow-700' : ($serahTerimaData['status'] === 'selesai' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') ?>">
                        <?= ucfirst($serahTerimaData['status']) ?>
                    </span>
                </div>
                <?php if ($serahTerimaData['metode_pengambilan'] === 'diantar' && !empty($serahTerimaData['status_pengiriman'])): ?>
                    <div class="flex justify-between border-b border-gray-50 pb-2 pt-2"><span class="text-gray-500">Status Pengiriman</span>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-lg
                            <?= $serahTerimaData['status_pengiriman'] === 'menunggu' ? 'bg-yellow-100 text-yellow-700' : ($serahTerimaData['status_pengiriman'] === 'dalam_perjalanan' ? 'bg-blue-100 text-blue-700' : ($serahTerimaData['status_pengiriman'] === 'terima' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700')) ?>">
                            <?php 
                                $statusLabels = [
                                    'menunggu' => '⏳ Menunggu Pengiriman',
                                    'dalam_perjalanan' => '🚚 Dalam Perjalanan',
                                    'terima' => '✓ Terima / Sampai'
                                ];
                                echo $statusLabels[$serahTerimaData['status_pengiriman']] ?? ucfirst(str_replace('_', ' ', $serahTerimaData['status_pengiriman']));
                            ?>
                        </span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="mt-6 p-4 bg-green-50 border border-green-100 rounded-xl text-center">
                <p class="text-green-800 font-bold text-sm">Motor Anda Sudah Siap!</p>
                <p class="text-green-600 text-xs mt-1">Silakan datang atau tunggu kurir sesuai jadwal di atas.</p>
            </div>
        </div>

        <!-- BLOK: UPLOAD BUKTI TERIMA (ketika status pengiriman = terima) -->
        <?php if ($serahTerimaData['metode_pengambilan'] === 'diantar' && ($serahTerimaData['status_pengiriman'] ?? 'menunggu') === 'terima' && empty($serahTerimaData['bukti_terima'])): ?>
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-6">
                <div class="flex items-start space-x-3 mb-4">
                    <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <div>
                        <h3 class="font-bold text-blue-800">Upload Bukti Terima Motor</h3>
                        <p class="text-sm text-blue-700 mt-1">Motor Anda telah diterima. Silakan upload foto bukti terima untuk menyelesaikan proses.</p>
                    </div>
                </div>

                <form method="post" action="<?= base_url('/customer/bukti-terima/' . $transaksi['id']) ?>" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-blue-700 mb-2 uppercase tracking-wider">Upload Foto Bukti Terima</label>
                        <div class="relative">
                            <input type="file" name="bukti_terima" accept="image/*" required 
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-600 hover:file:bg-blue-700 file:text-white border border-blue-300 rounded-xl p-2 bg-white">
                            <p class="text-xs text-blue-600 mt-2">💡 Foto harus jelas menampilkan motor dan nomor polisi/identitas motor. Ukuran maksimal 2MB.</p>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-xl text-sm font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                        📸 Upload Bukti Terima
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <!-- BLOK: BUKTI TERIMA SUDAH DIUPLOAD -->
        <?php if (!empty($serahTerimaData['bukti_terima'])): ?>
            <div class="bg-green-50 border border-green-200 rounded-2xl p-6 mb-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-green-800">Bukti Terima Tersimpan</h3>
                        <p class="text-sm text-green-700">Motor Anda telah dikonfirmasi diterima dengan bukti foto.</p>
                    </div>
                </div>
                
                <div class="mt-4">
                    <p class="text-xs font-semibold text-green-700 mb-2 uppercase tracking-wider">Bukti Terima Anda:</p>
                    <div class="relative group max-w-xs">
                        <img src="<?= base_url($serahTerimaData['bukti_terima']) ?>" alt="Bukti Terima" class="rounded-xl border-2 border-green-200 shadow-md transition group-hover:opacity-90">
                        <a href="<?= base_url($serahTerimaData['bukti_terima']) ?>" target="_blank" class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                            <span class="bg-black bg-opacity-50 text-white px-3 py-1 rounded-lg text-xs font-medium">Lihat Full</span>
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- BLOK: SELESAI -->
    <?php if ($transaksi['status_transaksi'] === 'selesai'): ?>
        <div class="bg-green-50 border border-green-200 rounded-2xl p-8 text-center">
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h3 class="font-bold text-green-800 text-lg">Transaksi Selesai!</h3>
            <p class="text-sm text-green-700 mt-2">Terima kasih telah mempercayakan pembelian motor Anda kepada kami. Selamat berkendara!</p>
        </div>
    <?php endif; ?>

</div>
