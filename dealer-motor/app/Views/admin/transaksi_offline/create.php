<?= $this->include('templates/view_defaults') ?>
<?php
$customers = $customers ?? [];
$motors = $motors ?? [];
if (!function_exists('_rp')) {
    function _rp(float $a): string
    {
        return 'Rp ' . number_format($a, 0, ',', '.');
    }
}
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Buat Transaksi Offline</h1>
    <p class="text-sm text-gray-500 mb-6">Pilih pelanggan, motor, dan varian warna. Pembayaran langsung divalidasi.</p>

    <form method="post" action="<?= base_url('/admin/transaksi-offline/store') ?>">
        <div class="space-y-6">

            <!-- Pilih Pelanggan -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-900 text-sm mb-3">Pelanggan</h3>
                <select name="user_id" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= esc($c['nama_lengkap']) ?> — <?= esc($c['nik']) ?> — <?= esc($c['no_telepon']) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-gray-400 mt-2">Pelanggan belum terdaftar? <a href="<?= base_url('/admin/pelanggan/create') ?>" class="text-primary-600 font-medium">Tambah pelanggan baru</a></p>
            </div>

            <!-- Pilih Motor -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-900 text-sm mb-3">Motor</h3>
                <select name="motor_id" required id="motorSelect" onchange="updateHarga(); loadWarna()" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    <option value="">-- Pilih Motor --</option>
                    <?php foreach ($motors as $m): ?>
                        <option value="<?= $m['id'] ?>" data-harga="<?= $m['harga'] ?>">
                            <?= esc($m['nama_motor']) ?> — <?= esc($m['merek']) ?> — Stok: <?= $m['stok'] ?> — <?= _rp((float) $m['harga']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-lg font-extrabold text-primary-700 mt-3" id="hargaDisplay">Rp 0</p>
            </div>

            <!-- Pilih Warna -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-900 text-sm mb-3">Varian Warna</h3>
                <select name="warna_id" required id="warnaSelect" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                    <option value="">-- Pilih Warna --</option>
                </select>
                <p class="text-xs text-gray-400 mt-2">Stok tersedia ditampilkan di samping warna</p>
            </div>

            <!-- Pembayaran -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-900 text-sm mb-3">Pembayaran</h3>
                <div class="flex space-x-4 mb-4">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" name="tipe_pembayaran" value="cash" checked onchange="toggleOffLeasing()" class="text-primary-600">
                        <span class="text-sm font-medium">Cash</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="radio" name="tipe_pembayaran" value="leasing" onchange="toggleOffLeasing()" class="text-primary-600">
                        <span class="text-sm font-medium">Leasing</span>
                    </label>
                </div>

                <div id="offLeasingForm" class="hidden space-y-3 pt-2 border-t border-gray-100">
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Nama Leasing</label>
                        <select name="nama_leasing" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                            <option value="">-- Pilih Perusahaan Leasing --</option>
                            <option value="FIFGROUP">FIFGROUP</option>
                            <option value="ADIRA FINANCE">ADIRA FINANCE</option>
                            <option value="OTO FINANCE">OTO FINANCE</option>
                            <option value="BUSSAN AUTO FINANCE (BAF)">BUSSAN AUTO FINANCE (BAF)</option>
                            <option value="MUF (MANDIRI UTAMA FINANCE)">MUF (MANDIRI UTAMA FINANCE)</option>
                            <option value="WOM FINANCE">WOM FINANCE</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Tenor</label>
                            <select name="tenor" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                                <option value="12">12 Bulan</option>
                                <option value="24">24 Bulan</option>
                                <option value="36">36 Bulan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">DP (Rp)</label>
                            <input type="number" name="dp" min="0" step="100000" value="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700 mb-1">Cicilan</label>
                            <input type="text" id="offCicilan" readonly value="Rp 0" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-100">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-primary-600 text-white py-4 rounded-xl font-semibold text-sm hover:bg-primary-700 transition">Buat Transaksi Offline</button>
        </div>
    </form>
</div>

<script>
    function updateHarga() {
        const sel = document.getElementById('motorSelect');
        const opt = sel.options[sel.selectedIndex];
        const harga = opt && opt.dataset.harga ? parseInt(opt.dataset.harga) : 0;
        document.getElementById('hargaDisplay').textContent = 'Rp ' + harga.toLocaleString('id-ID');
    }

    function loadWarna() {
        const motorId = document.getElementById('motorSelect').value;
        const warnaSelect = document.getElementById('warnaSelect');
        
        // Clear existing options
        warnaSelect.innerHTML = '<option value="">-- Pilih Warna --</option>';
        
        if (!motorId) {
            return;
        }

        // Fetch warna variants via AJAX
        fetch(`<?= base_url('/api/motor-warna/') ?>${motorId}`)
            .then(response => response.json())
            .then(data => {
                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(warna => {
                        const option = document.createElement('option');
                        option.value = warna.id;
                        option.textContent = `${warna.warna} (Stok: ${warna.stok})`;
                        option.dataset.stok = warna.stok;
                        warnaSelect.appendChild(option);
                    });
                } else {
                    warnaSelect.innerHTML = '<option value="">Tidak ada varian warna tersedia</option>';
                }
            })
            .catch(error => {
                console.error('Error loading warna:', error);
                warnaSelect.innerHTML = '<option value="">Gagal memuat varian warna</option>';
            });
    }

    function toggleOffLeasing() {
        const val = document.querySelector('input[name="tipe_pembayaran"]:checked').value;
        document.getElementById('offLeasingForm').classList.toggle('hidden', val !== 'leasing');
    }
    
    // Hitung cicilan saat DP/tenor berubah
    document.querySelectorAll('input[name="dp"], select[name="tenor"]').forEach(el => {
        el.addEventListener('input', () => {
            const harga = parseInt(document.getElementById('motorSelect').selectedOptions[0]?.dataset.harga || 0);
            const dp = parseFloat(document.querySelector('input[name="dp"]').value) || 0;
            const tenor = parseInt(document.querySelector('select[name="tenor"]').value) || 12;
            
            const sisa = Math.max(0, harga - dp);
            
            // Biaya tambahan berdasarkan tenor
            let persentaseBiayaTambahan = 0;
            if (tenor === 12) {
                persentaseBiayaTambahan = 0.20; // 20% untuk 1 tahun
            } else if (tenor === 24) {
                persentaseBiayaTambahan = 0.30; // 30% untuk 2 tahun
            } else if (tenor === 36) {
                persentaseBiayaTambahan = 0.40; // 40% untuk 3 tahun
            }
            
            const cicilanPokok = sisa / tenor;
            const biayaTambahanPerBulan = cicilanPokok * persentaseBiayaTambahan;
            const cicilanTotal = cicilanPokok + biayaTambahanPerBulan;
            
            document.getElementById('offCicilan').value = 'Rp ' + Math.round(cicilanTotal).toLocaleString('id-ID');
        });
    });
</script>
