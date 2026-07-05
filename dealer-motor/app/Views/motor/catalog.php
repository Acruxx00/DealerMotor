<?php
// Defensif: default variabel dari controller
$motors    = $motors ?? [];
$merekList = $merekList ?? [];
$tipeList  = $tipeList ?? [];
$filters   = $filters ?? ['q' => '', 'merek' => '', 'tipe' => '', 'min_harga' => '', 'max_harga' => '', 'sort' => 'terbaru'];
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Katalog Motor</h1>
        <p class="text-gray-500 mt-1">Temukan motor yang sesuai dengan kebutuhan Anda</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">

        <!-- ============================================= -->
        <!-- SIDEBAR FILTER -->
        <!-- ============================================= -->
        <div class="lg:w-72 flex-shrink-0">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-bold text-gray-900">Filter</h2>
                    <a href="<?= base_url('/motor') ?>" class="text-xs text-primary-600 hover:text-primary-700 font-medium">
                        Reset
                    </a>
                </div>

                <form method="get" action="<?= base_url('/motor') ?>" id="filterForm">

                    <!-- Pencarian -->
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Cari Motor</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>"
                                placeholder="Nama atau merek..."
                                class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                        </div>
                    </div>

                    <!-- Merek -->
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Merek</label>
                        <select name="merek" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                            <option value="">Semua Merek</option>
                            <?php foreach ($merekList as $merek): ?>
                                <option value="<?= esc($merek) ?>" <?= ($filters['merek'] ?? '') == $merek ? 'selected' : '' ?>>
                                    <?= esc($merek) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Tipe -->
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipe</label>
                        <select name="tipe" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                            <option value="">Semua Tipe</option>
                            <?php foreach ($tipeList as $tipe): ?>
                                <option value="<?= esc($tipe) ?>" <?= ($filters['tipe'] ?? '') == $tipe ? 'selected' : '' ?>>
                                    <?= esc($tipe) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Rentang Harga -->
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Rentang Harga</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_harga" value="<?= esc($filters['min_harga'] ?? '') ?>"
                                placeholder="Min" min="0" step="1000000"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                            <input type="number" name="max_harga" value="<?= esc($filters['max_harga'] ?? '') ?>"
                                placeholder="Max" min="0" step="1000000"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Dalam Rupiah</p>
                    </div>

                    <!-- Urutkan -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Urutkan</label>
                        <select name="sort" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50">
                            <option value="terbaru" <?= ($filters['sort'] ?? '') == 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="termurah" <?= ($filters['sort'] ?? '') == 'termurah' ? 'selected' : '' ?>>Harga Terendah</option>
                            <option value="termahal" <?= ($filters['sort'] ?? '') == 'termahal' ? 'selected' : '' ?>>Harga Tertinggi</option>
                            <option value="nama_az" <?= ($filters['sort'] ?? '') == 'nama_az' ? 'selected' : '' ?>>Nama A-Z</option>
                            <option value="stok_terbanyak" <?= ($filters['sort'] ?? '') == 'stok_terbanyak' ? 'selected' : '' ?>>Stok Terbanyak</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full bg-primary-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-primary-700 transition">
                        Terapkan Filter
                    </button>
                </form>
            </div>
        </div>

        <!-- ============================================= -->
        <!-- HASIL MOTOR -->
        <!-- ============================================= -->
        <div class="flex-1">
            <!-- Info Hasil -->
            <div class="flex items-center justify-between mb-6">
                <p class="text-sm text-gray-500">
                    Menampilkan <strong class="text-gray-900"><?= count($motors) ?></strong> motor
                    <?php if ($filters['q']): ?>
                        untuk "<strong class="text-gray-900"><?= esc($filters['q']) ?></strong>"
                    <?php endif; ?>
                </p>
            </div>

            <!-- Grid Motor -->
            <?php if (empty($motors)): ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
                    <svg class="w-20 h-20 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-400 mb-1">Motor Tidak Ditemukan</h3>
                    <p class="text-sm text-gray-400 mb-4">Coba ubah filter pencarian Anda</p>
                    <a href="<?= base_url('/motor') ?>" class="inline-flex items-center text-sm text-primary-600 font-semibold hover:text-primary-700">
                        Reset Filter
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    <?php foreach ($motors as $m): ?>
                        <a href="<?= base_url('/motor/' . $m['id']) ?>" class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl hover:border-gray-200 transition-all duration-300 hover:-translate-y-1">
                            <!-- Gambar -->
                            <div class="relative h-48 bg-gray-100 overflow-hidden">
                                <?php if ($m['gambar'] && file_exists(FCPATH . $m['gambar'])): ?>
                                    <img src="<?= base_url($m['gambar']) ?>" alt="<?= esc($m['nama_motor']) ?>"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                        <div class="text-center">
                                            <svg class="w-14 h-14 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            <p class="text-xs text-gray-400 mt-1 font-medium"><?= esc($m['merek']) ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-xs font-semibold px-2.5 py-1 rounded-lg text-gray-700">
                                    <?= esc($m['tipe']) ?>
                                </span>
                                <span class="absolute top-3 right-3 bg-green-500/90 backdrop-blur-sm text-xs font-semibold px-2.5 py-1 rounded-lg text-white">
                                    Stok: <?= $m['stok'] ?>
                                </span>
                            </div>
                            <!-- Info -->
                            <div class="p-4">
                                <p class="text-xs text-gray-400 font-medium mb-1"><?= esc($m['merek']) ?> &middot; <?= $m['tahun'] ?></p>
                                <h3 class="font-bold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors line-clamp-1">
                                    <?= esc($m['nama_motor']) ?>
                                </h3>
                                <p class="text-primary-600 font-extrabold">
                                    <?= 'Rp ' . number_format($m['harga'], 0, ',', '.') ?>
                                </p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>