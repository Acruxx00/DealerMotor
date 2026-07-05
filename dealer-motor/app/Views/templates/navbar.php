<nav class="bg-dark shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Logo / Brand -->
            <a href="<?= base_url('/') ?>" class="flex items-center space-x-3 flex-shrink-0">
                <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <span class="text-white font-bold text-lg leading-tight block">MOTOR<span class="text-primary-500">HUB</span></span>
                    <span class="text-gray-400 text-[10px] uppercase tracking-widest">Dealer Resmi</span>
                </div>
            </a>

            <!-- Menu Kiri -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="<?= base_url('/') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                    Beranda
                </a>
                <a href="<?= base_url('/motor') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                    Katalog
                </a>

                <?php if (session()->get('logged_in')): ?>
                    <?php $level = session()->get('level'); ?>

                    <?php if ($level == 3): ?>
                        <!-- Menu Customer -->
                        <a href="<?= base_url('/customer/transaksi') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            Transaksi Saya
                        </a>
                        <a href="<?= base_url('/customer/profil') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            Profil
                        </a>
                    <?php elseif ($level == 1): ?>
                        <!-- Menu Admin -->
                        <a href="<?= base_url('/admin/motor') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            Stok Motor
                        </a>
                        <a href="<?= base_url('/admin/pelanggan') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            Pelanggan
                        </a>

                        <!-- MENU BARU: VERIFIKASI CUSTOMER -->
                        <a href="<?= base_url('/admin/verifikasi') ?>" class="nav-link px-3 py-2 text-sm font-medium text-yellow-400 rounded-md hover:text-yellow-300 hover:bg-gray-800">
                            Verifikasi Customer
                        </a>
                        <!-- END MENU BARU -->

                        <a href="<?= base_url('/admin/transaksi-offline') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            Transaksi Offline
                        </a>
                        <a href="<?= base_url('/admin/pembayaran') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            Pembayaran
                        </a>
                    <?php elseif ($level == 2): ?>
                        <!-- Menu Gudang -->
                        <a href="<?= base_url('/gudang/pdi') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            PDI
                        </a>
                        <a href="<?= base_url('/gudang/serah-terima') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            Serah Terima
                        </a>

                    <?php elseif ($level == 0): ?>
                        <!-- Menu Owner -->
                        <a href="<?= base_url('/owner/laporan') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            Laporan
                        </a>
                        <a href="<?= base_url('/owner/transaksi') ?>" class="nav-link px-3 py-2 text-sm font-medium text-gray-300 rounded-md hover:text-white">
                            Transaksi
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Menu Kanan -->
            <div class="flex items-center space-x-3">

                <?php if (!session()->get('logged_in')): ?>
                    <!-- Belum login -->
                    <a href="<?= base_url('/login') ?>" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition">
                        Masuk
                    </a>
                    <a href="<?= base_url('/register') ?>" class="px-4 py-2 text-sm font-medium bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                        Daftar
                    </a>
                <?php else: ?>
                    <!-- Sudah login -->
                    <div class="relative" id="userMenu">
                        <button onclick="toggleDropdown()" class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-gray-700 transition">
                            <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-bold">
                                    <?= strtoupper(substr(session()->get('nama_lengkap'), 0, 1)) ?>
                                </span>
                            </div>
                            <div class="hidden sm:block text-left">
                                <div class="text-white text-sm font-medium leading-tight">
                                    <?= session()->get('nama_lengkap') ?>
                                </div>
                                <div class="text-gray-400 text-[11px]">
                                    <?php
                                    $levelLabels = [0 => 'Owner', 1 => 'Admin', 2 => 'Gudang', 3 => 'Customer'];
                                    echo $levelLabels[session()->get('level')] ?? 'User';
                                    ?>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown -->
                        <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-100 py-1 z-50">
                            <a href="<?= base_url('/logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-medium">
                                Keluar
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Hamburger Mobile -->
                <button onclick="toggleMobile()" class="md:hidden p-2 rounded-lg hover:bg-gray-700 transition">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden pb-4 border-t border-gray-700 mt-2 pt-3">
            <a href="<?= base_url('/') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Beranda</a>
            <a href="<?= base_url('/motor') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Katalog</a>

            <?php if (session()->get('logged_in')): ?>
                <?php $level = session()->get('level'); ?>
                <hr class="border-gray-700 my-2">

                <?php if ($level == 3): ?>
                    <a href="<?= base_url('/customer/transaksi') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Transaksi Saya</a>
                    <a href="<?= base_url('/customer/profil') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Profil</a>
                <?php elseif ($level == 1): ?>
                    <a href="<?= base_url('/admin/motor') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Stok Motor</a>
                    <a href="<?= base_url('/admin/pelanggan') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Pelanggan</a>

                    <!-- MENU BARU: VERIFIKASI CUSTOMER (MOBILE) -->
                    <a href="<?= base_url('/admin/verifikasi') ?>" class="block px-3 py-2 text-sm text-yellow-400 hover:text-yellow-300 hover:bg-gray-700 rounded-md font-medium">Verifikasi Customer</a>
                    <!-- END MENU BARU -->

                    <a href="<?= base_url('/admin/transaksi-offline') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Transaksi Offline</a>
                    <a href="<?= base_url('/admin/pembayaran') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Pembayaran</a>
                <?php elseif ($level == 2): ?>
                    <a href="<?= base_url('/gudang/pdi') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">PDI</a>
                    <a href="<?= base_url('/gudang/serah-terima') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Serah Terima</a>

                <?php elseif ($level == 0): ?>
                    <a href="<?= base_url('/owner/laporan') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Laporan</a>
                    <a href="<?= base_url('/owner/transaksi') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Transaksi</a>
                <?php endif; ?>

                <hr class="border-gray-700 my-2">
                <a href="<?= base_url('/logout') ?>" class="block px-3 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-gray-700 rounded-md font-medium">Keluar</a>
            <?php else: ?>
                <hr class="border-gray-700 my-2">
                <a href="<?= base_url('/login') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Masuk</a>
                <a href="<?= base_url('/register') ?>" class="block px-3 py-2 text-sm text-gray-300 hover:text-white hover:bg-gray-700 rounded-md">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
    // Toggle dropdown user menu
    function toggleDropdown() {
        const menu = document.getElementById('dropdownMenu');
        menu.classList.toggle('hidden');
    }

    // Toggle mobile menu
    function toggleMobile() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    }

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function(e) {
        const menu = document.getElementById('userMenu');
        const dropdown = document.getElementById('dropdownMenu');
        if (menu && dropdown && !menu.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>