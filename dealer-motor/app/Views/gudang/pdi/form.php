<?= $this->include('templates/view_defaults') ?>
<?php
$transaksi  = $transaksi ?? [];
$checklist  = $checklist ?? [];
$existingPdi = $existingPdi ?? [];
if (!function_exists('_rp')) {
    function _rp(float $a): string
    {
        return 'Rp ' . number_format($a, 0, ',', '.');
    }
}

// Parse existing PDI data untuk pre-fill checkbox
$existingChecks = [];
if (!empty($existingPdi)) {
    foreach (['body', 'rangka', 'listrik', 'mesin'] as $kat) {
        if (!empty($existingPdi[$kat])) {
            $decoded = json_decode($existingPdi[$kat], true);
            if (is_array($decoded)) {
                foreach ($decoded as $idx => $val) {
                    $existingChecks[$kat . '_' . $idx] = ($val['status'] === true || $val['status'] === '1' || $val['status'] === 1);
                }
            }
        }
    }
}

$kategoriLabels = [
    'body'   => ['label' => 'Body & Eksterior', 'icon' => 'M4 4h16M4 4v16h16V4M4 4l4 4'],
    'rangka' => ['label' => 'Rangka & Ban', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h2'],
    'listrik' => ['label' => 'Sistem Kelistrikan', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
    'mesin'  => ['label' => 'Mesin & Performa', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 4.017 0l-1.093.09c-.725 3.528-3.996 5.997-7.857 5.997-4.169 0-7.439-3.076-7.439-7.22 0-3.139 2.619-5.588 5.85-5.938'],
];
$kategoriColors = [
    'body'   => 'border-blue-500',
    'rangka' => 'border-yellow-500',
    'listrik' => 'border-green-500',
    'mesin'  => 'border-red-500',
];
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <nav class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
        <a href="<?= base_url('/gudang/pdi') ?>" class="hover:text-gray-600">PDI</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-700 font-medium"><?= esc($transaksi['nama_motor']) ?></span>
    </nav>

    <!-- Info Motor -->
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
            <div><span class="text-gray-500">Motor</span><br><span class="font-semibold"><?= esc($transaksi['nama_motor']) ?></span></div>
            <div><span class="text-gray-500">Tipe</span><br><span class="font-semibold"><?= esc($transaksi['merek']) ?> <?= esc($transaksi['tipe']) ?></span></div>
            <div><span class="text-gray-500">Warna</span><br><span class="font-semibold"><?= esc($transaksi['warna']) ?></span></div>
            <div><span class="text-gray-500">Customer</span><br><span class="font-semibold"><?= esc($transaksi['nama_lengkap']) ?></span></div>
        </div>
    </div>

    <!-- Form PDI -->
    <form method="post" action="<?= base_url('/gudang/pdi/submit/' . $transaksi['id']) ?>">
        <input type="hidden" name="_method" value="POST">

        <?php $sectionIndex = 0; ?>
        <?php foreach ($checklist as $kategori => $items): ?>
            <?php $sectionIndex++; ?>
            <div class="bg-white rounded-2xl border-l-4 <?= $kategoriColors[$kategori] ?> mb-5 overflow-hidden">
                <div class="p-5 border-b border-gray-100 bg-gray-50">
                    <h3 class="font-bold text-gray-900 flex items-center space-x-2">
                        <span class="w-7 h-7 bg-gray-200 rounded-full flex items-center justify-center text-sm font-bold text-gray-600"><?= $sectionIndex ?></span>
                        <?= esc($kategoriLabels[$kategori]['label']) ?>
                    </h3>
                </div>
                <div class="p-5 space-y-2.5">
                    <?php foreach ($items as $index => $itemText): ?>
                        <?php
                        $fieldName = 'pdi_' . $kategori . '_' . $index;
                        $isChecked = isset($existingChecks[$kategori . '_' . $index]) && $existingChecks[$kategori . '_' . $index];
                        ?>
                        <label class="flex items-start space-x-3 cursor-pointer group py-1 px-2 rounded-lg hover:bg-gray-50 transition">
                            <input type="checkbox" name="<?= $fieldName ?>" value="1"
                                <?= $isChecked ? 'checked' : '' ?>
                                class="mt-0.5 w-5 h-5 text-primary-600 border-gray-300 rounded focus:ring-primary-500 flex-shrink-0 cursor-pointer">
                            <span class="text-sm text-gray-700 group-hover:text-gray-900 transition"><?= esc($itemText) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Catatan -->
        <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
            <h3 class="font-bold text-gray-900 mb-3">Catatan Tambahan</h3>
            <textarea name="catatan" rows="3"
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 resize-none"
                placeholder="Tuliskan catatan jika diperlukan (opsional)"><?= !empty($existingPdi['catatan']) ? esc($existingPdi['catatan']) : '' ?></textarea>
        </div>

        <!-- Ringkasan JS -->
        <div class="bg-gray-800 rounded-2xl p-5 mb-6">
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-300 font-medium">Total Item Diperiksa:</span>
                <span class="text-white font-bold" id="totalItems">0</span>
            </div>
            <div class="flex items-center justify-between text-sm mt-1">
                <span class="text-gray-300 font-medium">Item Lulus:</span>
                <span class="text-green-400 font-bold" id="passItems">0</span>
            </div>
            <div class="flex items-center justify-between text-sm mt-1">
                <span class="text-gray-300 font-medium">Item Gagal:</span>
                <span class="text-red-400 font-bold" id="failItems">0</span>
            </div>
            <div class="mt-3 h-2 bg-gray-700 rounded-full overflow-hidden">
                <div id="progressBar" class="h-full bg-green-500 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" onclick="return confirmPDI()"
            class="w-full bg-primary-600 text-white py-4 rounded-xl font-semibold text-sm hover:bg-primary-700 active:scale-[0.98] transition-all shadow-lg shadow-red-200">
            Submit PDI
        </button>
    </form>
</div>

<script>
    // Hitung checklist secara real-time
    function updatePdiSummary() {
        const checks = document.querySelectorAll('input[type="checkbox"][name^="pdi_"]');
        const total = checks.length;
        let passed = 0;
        checks.forEach(c => {
            if (c.checked) passed++;
        });
        const failed = total - passed;
        const pct = total > 0 ? (passed / total) * 100 : 0;

        document.getElementById('totalItems').textContent = total;
        document.getElementById('passItems').textContent = passed;
        document.getElementById('failItems').textContent = failed;

        const bar = document.getElementById('progressBar');
        bar.style.width = pct + '%';
        bar.className = 'h-full rounded-full transition-all duration-300 ' +
            (pct === 100 ? 'bg-green-500' : (pct > 50 ? 'bg-yellow-500' : 'bg-red-500'));
    }

    // Pasang listener ke semua checkbox
    document.querySelectorAll('input[type="checkbox"][name^="pdi_"]').forEach(c => {
        c.addEventListener('change', updatePdiSummary);
    });

    // Hitung saat halaman load
    updatePdiSummary();

    function confirmPDI() {
        const checks = document.querySelectorAll('input[type="checkbox"][name^="pdi_"]');
        let passed = 0;
        checks.forEach(c => {
            if (c.checked) passed++;
        });
        const total = checks.length;
        const failed = total - passed;

        if (failed > 0) {
            return confirm('Perhatian: ' + failed + ' dari ' + total + ' item TIDAK lulus.\n\nPDI akan ditandai GAGAL dan perlu diulang.\n\nLanjutkan submit?');
        }
        return true;
    }
</script>