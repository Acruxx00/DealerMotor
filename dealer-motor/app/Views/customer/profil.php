<?= $this->include('templates/view_defaults') ?>

<?php
$user = $user ?? [];
if (!function_exists('_rp')) {
    function _rp(float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}
?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Profil Saya</h1>

    <!-- Info Tidak Bisa Diubah -->
    <div class="bg-gray-50 rounded-2xl border border-gray-100 p-6 mb-6">
        <h3 class="font-semibold text-gray-900 text-sm mb-4">Data Identitas (Tidak Dapat Diubah)</h3>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Nama Lengkap</span>
                <span class="font-medium"><?= esc($user['nama_lengkap'] ?? '') ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">NIK</span>
                <span class="font-medium font-mono"><?= esc($user['nik'] ?? '') ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Alamat Lengkap</span>
                <span class="font-medium text-right">
                    <?= esc($user['alamat'] ?? '') ?>, 
                    Kel. <?= esc($user['kelurahan'] ?? '-') ?>, 
                    Kec. <?= esc($user['kecamatan'] ?? '-') ?>, 
                    <?= esc($user['kabupaten'] ?? '-') ?>, 
                    Prov. <?= esc($user['provinsi'] ?? '-') ?>, 
                    <?= esc($user['kode_pos'] ?? '-') ?>
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Level</span>
                <span class="font-medium">Customer</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Terdaftar Sejak</span>
                <span class="font-medium"><?= !empty($user['created_at']) ? date('d M Y', strtotime($user['created_at'])) : '-' ?></span>
            </div>
        </div>
    </div>

    <!-- Form Edit -->
    <form method="post" action="<?= base_url('/customer/profil/update') ?>" class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-900 text-sm mb-4">Data Yang Dapat Diperbarui</h3>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Penerima</label>
                <input type="text" name="nama_penerima" value="<?= esc($user['nama_penerima'] ?? '') ?>" required
                    maxlength="100"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Telepon</label>
                <input type="text" name="no_telepon" value="<?= esc($user['no_telepon'] ?? '') ?>" required
                    maxlength="14"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 14)"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
                <p class="text-xs text-gray-400 mt-1">12-14 digit angka</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" value="<?= esc($user['email'] ?? '') ?>" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50">
            </div>
        </div>

        <button type="submit"
            class="mt-6 bg-primary-600 text-white px-8 py-3 rounded-xl font-semibold text-sm hover:bg-primary-700 active:scale-[0.98] transition-all">
            Simpan Perubahan
        </button>
    </form>
</div>