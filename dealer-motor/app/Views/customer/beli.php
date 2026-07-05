<?= $this->include('templates/view_defaults') ?>

<?php
$motor = $motor ?? [];
$listWarna = $listWarna ?? []; // Tambahan untuk multi-warna
$selectedWarnaId = $selectedWarnaId ?? null; // Tambahan untuk auto-select

if (!function_exists('_badgeStatus')) {
    function _badgeStatus(string $status): string
    {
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

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-sm text-gray-400 mb-8">
        <a href="<?= base_url('/motor/' . $motor['id']) ?>" class="hover:text-gray-600 transition"><?= esc($motor['nama_motor']) ?></a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-700 font-medium">Pembelian</span>
    </nav>

    <form method="post" action="<?= base_url('/customer/beli/' . $motor['id']) ?>">

        <!-- Info Motor -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
            <div class="flex items-start space-x-4">
                <div class="w-32 h-24 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                    <?php if (!empty($motor['gambar']) && file_exists(FCPATH . $motor['gambar'])): ?>
                        <img src="<?= base_url($motor['gambar']) ?>" alt="" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <p class="text-xs text-gray-400 mb-1"><?= esc($motor['merek']) ?> &middot; <?= $motor['tahun'] ?> &middot; <?= esc($motor['tipe']) ?></p>
                    <h2 class="text-xl font-bold text-gray-900 mb-2"><?= esc($motor['nama_motor']) ?></h2>

                    <!-- Dropdown Varian Warna (Multi-Warna) -->
                    <?php if (!empty($listWarna)): ?>
                        <div class="flex items-center gap-2">
                            <label for="warna_id" class="text-xs text-gray-500 whitespace-nowrap">Varian Warna:</label>
                            <select name="warna_id" id="warna_id" required
                                class="flex-1 text-sm border border-gray-200 rounded-lg px-3 py-1.5 bg-gray-50 focus:ring-primary-500 focus:border-primary-500">
                                <?php foreach ($listWarna as $w): ?>
                                    <?php $warnaColor = \App\Models\MotorWarnaModel::getWarnaHexColor($w['warna']); ?>
                                    <option value="<?= $w['id'] ?>" <?= ($selectedWarnaId == $w['id']) ? 'selected' : '' ?> style="background-color: <?= htmlspecialchars($warnaColor['hex']) ?>; color: <?= htmlspecialchars($warnaColor['text']) ?>;">
                                        <?= esc($w['warna']) ?> (Stok: <?= $w['stok'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php else: ?>
                        <p class="text-xs text-red-500 italic">Stok tidak tersedia</p>
                    <?php endif; ?>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-xs text-gray-400">Harga OTR</p>
                    <p class="text-2xl font-extrabold text-primary-700"><?= _rp((float) $motor['harga']) ?></p>
                </div>
            </div>
        </div>

        <!-- Pilih Tipe Pembayaran -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
            <h3 class="font-bold text-gray-900 mb-4">Metode Pembayaran</h3>
            <div class="grid grid-cols-2 gap-4">
                <label class="relative cursor-pointer">
                    <input type="radio" name="tipe_pembayaran" value="cash" class="peer sr-only" checked onchange="toggleLeasing()">
                    <div class="border-2 border-gray-200 peer-checked:border-primary-600 rounded-xl p-4 transition hover:border-gray-300">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <span class="font-bold text-gray-900">Cash</span>
                        </div>
                        <p class="text-xs text-gray-500">Lunas di depan</p>
                    </div>
                </label>

                <label class="relative cursor-pointer">
                    <input type="radio" name="tipe_pembayaran" value="leasing" class="peer sr-only" onchange="toggleLeasing()">
                    <div class="border-2 border-gray-200 peer-checked:border-primary-600 rounded-xl p-4 transition hover:border-gray-300">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <span class="font-bold text-gray-900">Leasing</span>
                        </div>
                        <p class="text-xs text-gray-500">Cicilan ringan</p>
                    </div>
                </label>
            </div>
        </div>

        <!-- Form Leasing (hidden by default) -->
        <div id="leasingForm" class="bg-white rounded-2xl border border-gray-100 p-6 mb-6 hidden">
            <h3 class="font-bold text-gray-900 mb-4">Detail Leasing</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Perusahaan Leasing</label>
                    <select name="nama_leasing" id="nama_leasing"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                        <option value="">-- Pilih Perusahaan Leasing --</option>
                        <option value="FIFGROUP">FIFGROUP</option>
                        <option value="ADIRA FINANCE">ADIRA FINANCE</option>
                        <option value="OTO FINANCE">OTO FINANCE</option>
                        <option value="BUSSAN AUTO FINANCE (BAF)">BUSSAN AUTO FINANCE (BAF)</option>
                        <option value="MUF (MANDIRI UTAMA FINANCE)">MUF (MANDIRI UTAMA FINANCE)</option>
                        <option value="WOM FINANCE">WOM FINANCE</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tenor</label>
                        <select name="tenor" id="tenor" onchange="hitungCicilan()"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                            <option value="12">12 Bulan (1 Tahun)</option>
                            <option value="24">24 Bulan (2 Tahun)</option>
                            <option value="36">36 Bulan (3 Tahun)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Uang Muka (DP)</label>
                        <input type="number" name="dp" id="dp" min="0" max="<?= $motor['harga'] ?>"
                            value="0" step="100000" onchange="hitungCicilan()" oninput="hitungCicilan()"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    </div>
                </div>
                <!-- Kalkulasi Cicilan -->
                <div class="bg-blue-50 rounded-xl p-4">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Harga Motor</span>
                        <span class="font-medium"><?= _rp((float) $motor['harga']) ?></span>
                    </div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Uang Muka (DP)</span>
                        <span class="font-medium" id="dpDisplay">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600">Sisa Pembayaran</span>
                        <span class="font-medium" id="sisaDisplay"><?= _rp((float) $motor['harga']) ?></span>
                    </div>
                    <hr class="border-blue-200 my-2">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-semibold text-gray-700">Cicilan / Bulan</span>
                        <span class="text-lg font-extrabold text-blue-700" id="cicilanDisplay"><?= _rp((float) $motor['harga'] / 12) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Persetujuan -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
            <label class="flex items-start space-x-3 cursor-pointer group">
                <input type="checkbox" name="setuju" value="1" required
                    class="mt-1 w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                <span class="text-sm text-gray-600 group-hover:text-gray-800 transition">
                    Saya menyatakan data yang saya isi sudah benar dan saya menyetujui
                    <strong>syarat dan ketentuan</strong> pembelian motor di MotorHub.
                    Pembayaran yang sudah dilakukan <strong>tidak dapat dikembalikan</strong>.
                </span>
            </label>
        </div>

        <!-- Tombol Submit -->
        <button type="submit"
            class="w-full bg-primary-600 text-white py-4 rounded-xl font-semibold text-sm hover:bg-primary-700 active:scale-[0.98] transition-all shadow-lg shadow-red-200">
            Buat Pesanan
        </button>
    </form>
</div>

<script>
    const HARGA = <?= (float) $motor['harga'] ?>;

    function toggleLeasing() {
        const val = document.querySelector('input[name="tipe_pembayaran"]:checked').value;
        document.getElementById('leasingForm').classList.toggle('hidden', val !== 'leasing');
    }

    function hitungCicilan() {
        const dp = parseFloat(document.getElementById('dp').value) || 0;
        const tenor = parseInt(document.getElementById('tenor').value) || 12;
        const sisa = Math.max(0, HARGA - dp);
        
        // Simulasi Leasing dengan biaya tambahan berdasarkan tenor
        let persentaseBiayaTambahan = 0;
        if (tenor === 12) {
            persentaseBiayaTambahan = 0.20; // 20% untuk 1 tahun
        } else if (tenor === 24) {
            persentaseBiayaTambahan = 0.30; // 30% untuk 2 tahun
        } else if (tenor === 36) {
            persentaseBiayaTambahan = 0.40; // 40% untuk 3 tahun
        }
        
        const biayaTambahanPerBulan = (sisa / tenor) * persentaseBiayaTambahan;
        const cicilanPokok = sisa / tenor;
        const cicilanTotal = cicilanPokok + biayaTambahanPerBulan;
        const totalBiayaLeasing = (cicilanTotal * tenor) + dp;
        const dendaTelat = cicilanTotal * 0.1;

        document.getElementById('dpDisplay').textContent = 'Rp ' + dp.toLocaleString('id-ID');
        document.getElementById('sisaDisplay').textContent = 'Rp ' + Math.round(sisa).toLocaleString('id-ID');
        
        // Update display dengan biaya tambahan
        const cicilanDisplay = document.getElementById('cicilanDisplay');
        cicilanDisplay.innerHTML = `
            <div class="text-right">
                <div class="text-lg font-extrabold text-blue-700">Rp ${Math.round(cicilanTotal).toLocaleString('id-ID')}</div>
                <div class="text-xs text-gray-500 font-normal">(Incl. Biaya Tambahan Rp ${biayaTambahanPerBulan.toLocaleString('id-ID')}/bln)</div>
                <div class="text-xs text-red-500 font-normal mt-1">Denda Telat: Rp ${Math.round(dendaTelat).toLocaleString('id-ID')} (10%)</div>
                <div class="text-xs text-primary-700 font-bold mt-1">Total Bayar Leasing: Rp ${Math.round(totalBiayaLeasing).toLocaleString('id-ID')}</div>
            </div>
        `;
    }
</script>