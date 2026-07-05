<?php
// Defensif: set default jika variabel tidak tersedia dari controller
$stats          = $stats ?? ['total_motor' => 0, 'total_stok' => 0, 'transaksi_bulan' => 0, 'merek_list' => []];
$featuredMotors = $featuredMotors ?? [];
$motors         = $motors ?? [];
?>

<!-- ============================================= -->
<!-- HERO SECTION -->
<!-- ============================================= -->
<section class="relative bg-dark overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-primary-600 rounded-full filter blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-primary-500 rounded-full filter blur-3xl translate-x-1/3 translate-y-1/3"></div>
        <div class="absolute top-1/2 left-1/2 w-64 h-64 bg-red-400 rounded-full filter blur-2xl"></div>
    </div>

    <!-- Grid Pattern Overlay -->
    <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;1&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Teks Kiri -->
            <div>
                <div class="inline-flex items-center space-x-2 bg-primary-600/20 border border-primary-500/30 rounded-full px-4 py-1.5 mb-6">
                    <span class="w-2 h-2 bg-primary-500 rounded-full animate-pulse"></span>
                    <span class="text-primary-400 text-sm font-medium">Dealer Motor Resmi & Terpercaya</span>
                </div>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                    Temukan Motor
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-red-400">
                        Impian Anda
                    </span>
                </h1>

                <p class="text-gray-400 text-lg leading-relaxed mb-8 max-w-lg">
                    Beli motor baru dengan proses mudah dan cepat. Tersedia pembelian
                    <strong class="text-gray-300">online</strong> maupun datang langsung ke
                    <strong class="text-gray-300">showroom</strong> kami.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="<?= base_url('/motor') ?>"
                        class="inline-flex items-center justify-center px-8 py-4 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 active:scale-[0.98] transition-all shadow-lg shadow-red-900/30 text-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Lihat Katalog
                    </a>
                    <a href="<?= base_url('/register') ?>"
                        class="inline-flex items-center justify-center px-8 py-4 bg-white/10 text-white font-semibold rounded-xl hover:bg-white/20 active:scale-[0.98] transition-all border border-white/10 text-sm">
                        Daftar Sekarang
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Statistik Kanan -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 text-center hover:bg-white/10 transition">
                    <div class="text-3xl md:text-4xl font-extrabold text-white mb-1"><?= number_format($stats['total_motor']) ?></div>
                    <div class="text-gray-400 text-sm">Tipe Motor</div>
                </div>
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 text-center hover:bg-white/10 transition">
                    <div class="text-3xl md:text-4xl font-extrabold text-white mb-1"><?= number_format($stats['total_stok']) ?></div>
                    <div class="text-gray-400 text-sm">Unit Tersedia</div>
                </div>
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 text-center hover:bg-white/10 transition">
                    <div class="text-3xl md:text-4xl font-extrabold text-white mb-1"><?= count($stats['merek_list']) ?></div>
                    <div class="text-gray-400 text-sm">Merek Motor</div>
                </div>
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 text-center hover:bg-white/10 transition">
                    <div class="text-3xl md:text-4xl font-extrabold text-white mb-1"><?= number_format($stats['transaksi_bulan']) ?></div>
                    <div class="text-gray-400 text-sm">Transaksi Bulan Ini</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave Divider -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 60V30C240 0 480 0 720 30C960 60 1200 60 1440 30V60H0Z" fill="#f9fafb" />
        </svg>
    </div>
</section>

<!-- ============================================= -->
<!-- FEATURED MOTORS -->
<!-- ============================================= -->
<section class="py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-10">
            <div>
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Pilihan Terbaik</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-1">Motor Terbaru</h2>
            </div>
            <a href="<?= base_url('/motor') ?>" class="mt-4 md:mt-0 inline-flex items-center text-primary-600 font-semibold text-sm hover:text-primary-700 group">
                Lihat Semua Motor
                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

        <!-- Grid Motor -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($featuredMotors)): ?>
                <div class="col-span-full text-center py-16">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <p class="text-gray-400">Belum ada motor tersedia.</p>
                </div>
            <?php else: ?>
                <?php foreach ($featuredMotors as $m): ?>
                    <a href="<?= base_url('/motor/' . $m['id']) ?>" class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl hover:border-gray-200 transition-all duration-300 hover:-translate-y-1">
                        <!-- Gambar / Placeholder -->
                        <div class="relative h-52 bg-gray-100 overflow-hidden">
                            <?php if ($m['gambar'] && file_exists(FCPATH . $m['gambar'])): ?>
                                <img src="<?= base_url($m['gambar']) ?>" alt="<?= esc($m['nama_motor']) ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php else: ?>
                                <!-- Placeholder SVG -->
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                    <div class="text-center">
                                        <svg class="w-16 h-16 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <p class="text-xs text-gray-400 mt-2 font-medium"><?= esc($m['merek']) ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <!-- Badge Tipe -->
                            <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-xs font-semibold px-2.5 py-1 rounded-lg text-gray-700">
                                <?= esc($m['tipe']) ?>
                            </span>
                            <!-- Badge Stok -->
                            <span class="absolute top-3 right-3 bg-green-500/90 backdrop-blur-sm text-xs font-semibold px-2.5 py-1 rounded-lg text-white">
                                Stok: <?= $m['stok'] ?>
                            </span>
                        </div>
                        <!-- Info -->
                        <div class="p-5">
                            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-1"><?= esc($m['merek']) ?> &middot; <?= $m['tahun'] ?></p>
                            <h3 class="font-bold text-gray-900 text-lg mb-2 group-hover:text-primary-600 transition-colors line-clamp-1">
                                <?= esc($m['nama_motor']) ?>
                            </h3>
                            <div class="flex items-center justify-between">
                                <p class="text-primary-600 font-extrabold text-lg">
                                    <?= 'Rp ' . number_format($m['harga'], 0, ',', '.') ?>
                                </p>
                                <span class="text-gray-300 group-hover:text-primary-400 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- CARA PEMBELIAN -->
<!-- ============================================= -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Mudah & Cepat</span>
            <h2 class="text-3xl font-bold text-gray-900 mt-1">Cara Pembelian</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!-- Online -->
            <div class="relative bg-gray-50 rounded-2xl p-8 border border-gray-100">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Beli Online</h3>
                <ol class="space-y-3 text-sm text-gray-600">
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                        <span>Daftar akun & verifikasi KTP</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                        <span>Pilih motor & pilih metode pembayaran (Cash / Leasing)</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>
                        <span>Upload bukti pembayaran</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-xs font-bold">4</span>
                        <span>Pilih tanggal serah terima</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-green-500 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span>Motor siap diambil di showroom</span>
                    </li>
                </ol>
            </div>

            <!-- Offline -->
            <div class="relative bg-gray-50 rounded-2xl p-8 border border-gray-100">
                <div class="w-12 h-12 bg-gray-800 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Datang ke Showroom</h3>
                <ol class="space-y-3 text-sm text-gray-600">
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                        <span>Kunjungi showroom kami</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                        <span>Pilih motor langsung & tes ride</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>
                        <span>Admin membantu proses pembayaran (Cash / Leasing)</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-gray-800 text-white rounded-full flex items-center justify-center text-xs font-bold">4</span>
                        <span>Motor diperiksa (PDI) oleh tim gudang</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-green-500 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span>Serah terima langsung di tempat</span>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- KEUNGGULAN -->
<!-- ============================================= -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Kenapa MotorHub?</span>
            <h2 class="text-3xl font-bold text-gray-900 mt-1">Keunggulan Kami</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Keunggulan 1 -->
            <div class="text-center p-6 rounded-2xl hover:bg-white hover:shadow-lg transition-all border border-transparent hover:border-gray-100">
                <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">100% Resmi</h3>
                <p class="text-sm text-gray-500">Semua motor baru dengan garansi resmi pabrikan</p>
            </div>
            <!-- Keunggulan 2 -->
            <div class="text-center p-6 rounded-2xl hover:bg-white hover:shadow-lg transition-all border border-transparent hover:border-gray-100">
                <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Proses Cepat</h3>
                <p class="text-sm text-gray-500">Pembelian online diproses dalam hitungan menit</p>
            </div>
            <!-- Keunggulan 3 -->
            <div class="text-center p-6 rounded-2xl hover:bg-white hover:shadow-lg transition-all border border-transparent hover:border-gray-100">
                <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Leasing Fleksibel</h3>
                <p class="text-sm text-gray-500">Kerjasama dengan berbagai perusahaan leasing terpercaya</p>
            </div>
            <!-- Keunggulan 4 -->
            <div class="text-center p-6 rounded-2xl hover:bg-white hover:shadow-lg transition-all border border-transparent hover:border-gray-100">
                <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">PDI Ketat</h3>
                <p class="text-sm text-gray-500">Setiap motor diperiksa menyeluruh sebelum serah terima</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- CTA SECTION -->
<!-- ============================================= -->
<section class="py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-dark rounded-3xl p-10 md:p-14 text-center relative overflow-hidden">
            <!-- Background Glow -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary-600 rounded-full filter blur-3xl opacity-20 translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-red-500 rounded-full filter blur-3xl opacity-15 -translate-x-1/2 translate-y-1/2"></div>

            <div class="relative">
                <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-4">
                    Siap Memiliki Motor Baru?
                </h2>
                <p class="text-gray-400 mb-8 max-w-lg mx-auto">
                    Daftar sekarang dan pilih motor impian Anda. Proses mudah, cepat, dan transparan.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?= base_url('/register') ?>"
                        class="inline-flex items-center justify-center px-8 py-4 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition-all text-sm">
                        Daftar Gratis
                    </a>
                    <a href="<?= base_url('/motor') ?>"
                        class="inline-flex items-center justify-center px-8 py-4 bg-white/10 text-white font-semibold rounded-xl hover:bg-white/20 transition-all border border-white/10 text-sm">
                        Jelajahi Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>