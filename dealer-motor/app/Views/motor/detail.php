<?php
// Defensif: default variabel dari controller
$motor         = $motor ?? [];
$listWarna     = $listWarna ?? []; // Tambahan untuk multi-warna
$relatedMotors = $relatedMotors ?? [];
$isCustomer    = $isCustomer ?? false;
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-sm text-gray-400 mb-8">
        <a href="<?= base_url('/') ?>" class="hover:text-gray-600 transition">Beranda</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="<?= base_url('/motor') ?>" class="hover:text-gray-600 transition">Katalog</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-700 font-medium"><?= esc($motor['nama_motor']) ?></span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <!-- ============================================= -->
        <!-- GAMBAR MOTOR -->
        <!-- ============================================= -->
        <div>
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="relative aspect-[4/3] bg-gray-100">
                    <?php if ($motor['gambar'] && file_exists(FCPATH . $motor['gambar'])): ?>
                        <img src="<?= base_url($motor['gambar']) ?>" alt="<?= esc($motor['nama_motor']) ?>"
                            class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                            <div class="text-center">
                                <svg class="w-24 h-24 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <p class="text-gray-400 mt-3 font-medium"><?= esc($motor['merek']) ?></p>
                                <p class="text-gray-300 text-sm"><?= esc($motor['nama_motor']) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    <!-- Badge -->
                    <div class="absolute top-4 left-4 flex gap-2">
                        <span class="bg-white/90 backdrop-blur-sm text-xs font-semibold px-3 py-1.5 rounded-lg text-gray-700">
                            <?= esc($motor['tipe']) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================= -->
        <!-- INFO MOTOR -->
        <!-- ============================================= -->
        <div>
            <!-- Merek & Tahun -->
            <div class="flex items-center space-x-3 mb-3">
                <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">
                    <?= esc($motor['merek']) ?>
                </span>
                <span class="text-gray-400 text-sm"><?= $motor['tahun'] ?></span>
            </div>

            <!-- Nama -->
            <h1 class="text-3xl font-extrabold text-gray-900 mb-4"><?= esc($motor['nama_motor']) ?></h1>

            <!-- Harga -->
            <div class="bg-red-50 border border-red-100 rounded-2xl p-5 mb-6">
                <p class="text-sm text-red-600 font-medium mb-1">Harga OTR</p>
                <p class="text-3xl font-extrabold text-primary-700">
                    <?= 'Rp ' . number_format($motor['harga'], 0, ',', '.') ?>
                </p>
            </div>

            <!-- Stok Total -->
            <?php if ($motor['stok'] > 0): ?>
                <div class="flex items-center space-x-2 mb-6">
                    <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-sm font-medium text-green-700">Tersedia (Total Stok: <?= $motor['stok'] ?> unit)</span>
                </div>
            <?php else: ?>
                <div class="flex items-center space-x-2 mb-6">
                    <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                    <span class="text-sm font-medium text-red-600">Stok Habis</span>
                </div>
            <?php endif; ?>

            <!-- Spesifikasi & Varian Warna -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
                <h2 class="font-bold text-gray-900 mb-4">Spesifikasi & Varian</h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-50">
                        <span class="text-sm text-gray-500">Tipe</span>
                        <span class="text-sm font-medium text-gray-900"><?= esc($motor['tipe']) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-50">
                        <span class="text-sm text-gray-500">Tahun</span>
                        <span class="text-sm font-medium text-gray-900"><?= $motor['tahun'] ?></span>
                    </div>

                    <!-- Daftar Varian Warna -->
                    <div class="py-2">
                        <span class="block text-sm text-gray-500 mb-2">Varian Warna:</span>
                        <?php if (!empty($listWarna)): ?>
                            <div class="space-y-2">
                                <?php foreach ($listWarna as $w): ?>
                                    <?php $warnaColor = \App\Models\MotorWarnaModel::getWarnaHexColor($w['warna']); ?>
                                    <div class="flex justify-between items-center rounded-lg px-3 py-2" style="background-color: <?= htmlspecialchars($warnaColor['hex']) ?>; color: <?= htmlspecialchars($warnaColor['text']) ?>;">
                                        <span class="text-sm font-medium"><?= esc($w['warna']) ?></span>
                                        <span class="text-xs font-semibold <?= $w['stok'] > 0 ? 'text-green-600' : 'text-red-500' ?>">
                                            Stok: <?= $w['stok'] ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-sm text-gray-400 italic">Belum ada varian warna.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Deskripsi -->
            <?php if ($motor['deskripsi']): ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
                    <h2 class="font-bold text-gray-900 mb-3">Deskripsi</h2>
                    <p class="text-sm text-gray-600 leading-relaxed"><?= nl2br(esc($motor['deskripsi'])) ?></p>
                </div>
            <?php endif; ?>

            <!-- Tombol Aksi -->
            <?php if ($motor['stok'] > 0): ?>
                <?php if ($isCustomer): ?>
                    <a href="<?= base_url('/customer/beli/' . $motor['id']) ?>"
                        class="block w-full bg-primary-600 text-white text-center py-4 rounded-xl font-semibold text-sm hover:bg-primary-700 active:scale-[0.98] transition-all shadow-lg shadow-red-200">
                        Beli Sekarang
                    </a>
                <?php elseif (session()->get('logged_in')): ?>
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 text-sm text-center py-4 rounded-xl">
                        Halaman pembelian hanya tersedia untuk akun Customer.
                    </div>
                <?php else: ?>
                    <a href="<?= base_url('/login') ?>"
                        class="block w-full bg-primary-600 text-white text-center py-4 rounded-xl font-semibold text-sm hover:bg-primary-700 active:scale-[0.98] transition-all shadow-lg shadow-red-200">
                        Masuk untuk Membeli
                    </a>
                    <p class="text-center text-xs text-gray-400 mt-3">
                        Belum punya akun? <a href="<?= base_url('/register') ?>" class="text-primary-600 font-medium hover:text-primary-700">Daftar gratis</a>
                    </p>
                <?php endif; ?>
            <?php else: ?>
                <button disabled
                    class="block w-full bg-gray-300 text-gray-500 text-center py-4 rounded-xl font-semibold text-sm cursor-not-allowed">
                    Stok Habis
                </button>
            <?php endif; ?>

            <!-- Info Pembayaran -->
            <div class="mt-6 grid grid-cols-2 gap-3">
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <svg class="w-6 h-6 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <p class="text-xs font-semibold text-gray-700">Cash</p>
                    <p class="text-[11px] text-gray-400">Lunas di depan</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <svg class="w-6 h-6 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <p class="text-xs font-semibold text-gray-700">Leasing</p>
                    <p class="text-[11px] text-gray-400">Cicilan ringan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================= -->
    <!-- MOTOR TERKAIT -->
    <!-- ============================================= -->
    <?php if (!empty($relatedMotors)): ?>
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Motor <?= esc($motor['merek']) ?> Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($relatedMotors as $rm): ?>
                    <a href="<?= base_url('/motor/' . $rm['id']) ?>" class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-lg transition-all hover:-translate-y-1">
                        <div class="relative h-40 bg-gray-100">
                            <?php if ($rm['gambar'] && file_exists(FCPATH . $rm['gambar'])): ?>
                                <img src="<?= base_url($rm['gambar']) ?>" alt="<?= esc($rm['nama_motor']) ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-sm text-gray-900 group-hover:text-primary-600 transition-colors line-clamp-1 mb-1">
                                <?= esc($rm['nama_motor']) ?>
                            </h3>
                            <p class="text-primary-600 font-bold text-sm">
                                <?= 'Rp ' . number_format($rm['harga'], 0, ',', '.') ?>
                            </p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

</div>