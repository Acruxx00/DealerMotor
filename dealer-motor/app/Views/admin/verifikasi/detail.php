<?= $this->include('templates/view_defaults') ?>
<?php $user = $user ?? []; ?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="flex items-center space-x-2 text-sm text-gray-400 mb-6">
        <a href="<?= base_url('/admin/verifikasi') ?>" class="hover:text-gray-600">Verifikasi</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-700 font-medium">Detail Verifikasi</span>
    </nav>

    <h1 class="text-2xl font-bold text-gray-900 mb-6">Verifikasi Akun Customer</h1>

    <!-- Data Pribadi -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
        <h2 class="font-bold text-gray-900 mb-4">Data Pribadi</h2>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><span class="text-gray-500">Nama:</span> <span class="font-medium ml-1"><?= esc($user['nama_lengkap']) ?></span></div>
            <div><span class="text-gray-500">NIK:</span> <span class="font-mono font-medium ml-1"><?= esc($user['nik']) ?></span></div>
            <div><span class="text-gray-500">Email:</span> <span class="font-medium ml-1"><?= esc($user['email']) ?></span></div>
            <div><span class="text-gray-500">Telepon:</span> <span class="font-medium ml-1"><?= esc($user['no_telepon']) ?></span></div>
            <div class="col-span-2">
                <span class="text-gray-500">Alamat:</span> 
                <span class="font-medium ml-1">
                    <?= esc($user['alamat']) ?>, 
                    Kel. <?= esc($user['kelurahan'] ?? '-') ?>, 
                    Kec. <?= esc($user['kecamatan'] ?? '-') ?>, 
                    <?= esc($user['kabupaten'] ?? '-') ?>, 
                    <?= esc($user['provinsi'] ?? '-') ?> 
                    <?= esc($user['kode_pos'] ?? '') ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Gambar KTP -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
        <h2 class="font-bold text-gray-900 mb-4">Foto KTP</h2>
        <?php if (!empty($user['gambar_ktp']) && file_exists(FCPATH . $user['gambar_ktp'])): ?>
            <img src="<?= base_url($user['gambar_ktp']) ?>" alt="KTP" class="max-w-md rounded-xl shadow border">
        <?php else: ?>
            <p class="text-sm text-red-500 italic">Foto KTP tidak ditemukan.</p>
        <?php endif; ?>
    </div>

    <!-- Aksi -->
    <?php if ($user['status_akun'] === 'menunggu_verifikasi'): ?>
        <div class="bg-white rounded-2xl border border-gray-100 p-6 flex flex-col sm:flex-row gap-3">
            <form method="post" action="<?= base_url('/admin/verifikasi/approve/' . $user['id']) ?>" class="flex-1">
                <!-- TAMBAHKAN CSRF INI -->
                <?= csrf_field() ?>
                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition">ACC Akun & Kirim Notifikasi</button>
            </form>
            <form method="post" action="<?= base_url('/admin/verifikasi/reject/' . $user['id']) ?>" class="flex-1" onsubmit="return confirm('Tolak registrasi ini?')">
                <!-- TAMBAHKAN CSRF INI -->
                <?= csrf_field() ?>
                <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-red-700 transition">Tolak</button>
            </form>
        </div>
    <?php elseif ($user['status_akun'] === 'aktif'): ?>
        <div class="bg-green-50 border border-green-200 rounded-2xl p-6 text-center">
            <p class="text-green-700 font-medium">✅ Akun ini sudah aktif dan terverifikasi.</p>
        </div>
    <?php elseif ($user['status_akun'] === 'ditolak'): ?>
        <div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center">
            <p class="text-red-700 font-medium">❌ Registrasi akun ini telah ditolak.</p>
        </div>
    <?php endif; ?>
</div>