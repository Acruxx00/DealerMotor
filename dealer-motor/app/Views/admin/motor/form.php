<?= $this->include('templates/view_defaults') ?>

<?php
$motor     = $motor ?? [];
$listWarna = $listWarna ?? [];
$mode      = $mode ?? 'create';
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6"><?= $mode === 'edit' ? 'Edit Motor' : 'Tambah Motor Baru' ?></h1>

    <form action="<?= $mode === 'edit' ? base_url('/admin/motor/update/' . $motor['id']) : base_url('/admin/motor/store') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="bg-white rounded-2xl border border-gray-100 p-6 space-y-5">

            <!-- Input Info Dasar Motor -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Motor <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_motor" value="<?= esc($motor['nama_motor'] ?? '') ?>" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Merek <span class="text-red-500">*</span></label>
                    <input type="text" name="merek" value="<?= esc($motor['merek'] ?? '') ?>" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe <span class="text-red-500">*</span></label>
                    <select name="tipe" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:ring-primary-500 focus:border-primary-500">
                        <option value="Matic" <?= ($motor['tipe'] ?? '') === 'Matic' ? 'selected' : '' ?>>Matic</option>
                        <option value="Sport" <?= ($motor['tipe'] ?? '') === 'Sport' ? 'selected' : '' ?>>Sport</option>
                        <option value="Cub" <?= ($motor['tipe'] ?? '') === 'Cub' ? 'selected' : '' ?>>Cub</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                    <input type="number" name="tahun" value="<?= esc($motor['tahun'] ?? date('Y')) ?>" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="harga" value="<?= esc($motor['harga'] ?? 0) ?>" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-primary-500 focus:border-primary-500"><?= esc($motor['deskripsi'] ?? '') ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Motor</label>
                <input type="file" name="gambar" accept="image/*"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer border border-gray-200 rounded-xl p-2">
                <?php if ($mode === 'edit' && !empty($motor['gambar'])): ?>
                    <div class="mt-2 flex items-center gap-2">
                        <img src="<?= base_url($motor['gambar']) ?>" alt="" class="w-16 h-12 object-cover rounded-lg">
                        <p class="text-xs text-gray-400">Biarkan kosong jika tidak ingin mengganti gambar.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- ======================================================= -->
            <!-- BAGIAN VARIAN WARNA & STOK (MULTI INPUT)                -->
            <!-- ======================================================= -->
            <div class="border-t border-gray-100 pt-5">
                <label class="block text-sm font-bold text-gray-800 mb-3">Varian Warna & Stok <span class="text-red-500">*</span></label>
                <p class="text-xs text-gray-400 mb-4">Tambahkan setiap warna beserta stoknya. Stok total di katalog akan dihitung otomatis dari sini.</p>

                <div id="warna-container" class="space-y-3">
                    <?php if (!empty($listWarna)): ?>
                        <!-- MODE EDIT: Tampilkan varian warna yang sudah ada di database -->
                        <?php foreach ($listWarna as $w): ?>
                            <div class="flex gap-2 items-center warna-row bg-gray-50 p-2 rounded-lg">
                                <input type="text" name="warna[]" value="<?= esc($w['warna']) ?>" placeholder="Contoh: Hitam Doff" required
                                    class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
                                <input type="number" name="stok_warna[]" value="<?= $w['stok'] ?>" placeholder="Stok" min="0" required
                                    class="w-24 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
                                <button type="button" onclick="this.parentElement.remove()"
                                    class="text-red-400 hover:text-red-600 font-bold px-2 text-xl leading-none transition" title="Hapus varian ini">&times;</button>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- MODE TAMBAH: Satu baris kosong default -->
                        <div class="flex gap-2 items-center warna-row bg-gray-50 p-2 rounded-lg">
                            <input type="text" name="warna[]" placeholder="Contoh: Merah Racing" required
                                class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
                            <input type="number" name="stok_warna[]" placeholder="Stok" min="0" required
                                class="w-24 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
                            <button type="button" onclick="this.parentElement.remove()"
                                class="text-red-400 hover:text-red-600 font-bold px-2 text-xl leading-none transition" title="Hapus varian ini">&times;</button>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Tombol Tambah Varian -->
                <button type="button" onclick="addWarnaRow()"
                    class="mt-3 inline-flex items-center gap-1.5 text-sm text-primary-600 font-semibold hover:text-primary-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Varian Warna
                </button>
            </div>
            <!-- ======================================================= -->

        </div>

        <!-- Tombol Submit -->
        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm hover:bg-primary-700 transition shadow-lg shadow-red-100">
                <?= $mode === 'edit' ? 'Update Motor' : 'Simpan Motor' ?>
            </button>
            <a href="<?= base_url('/admin/motor') ?>" class="bg-gray-100 text-gray-600 px-6 py-2.5 rounded-xl font-semibold text-sm hover:bg-gray-200 transition">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    // Fungsi JavaScript untuk menambahkan baris input warna baru
    function addWarnaRow() {
        const container = document.getElementById('warna-container');
        const row = document.createElement('div');
        row.className = 'flex gap-2 items-center warna-row bg-gray-50 p-2 rounded-lg';
        row.innerHTML = `
            <input type="text" name="warna[]" placeholder="Warna Baru" required 
                   class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
            <input type="number" name="stok_warna[]" placeholder="Stok" min="0" required 
                   class="w-24 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
            <button type="button" onclick="this.parentElement.remove()" 
                    class="text-red-400 hover:text-red-600 font-bold px-2 text-xl leading-none transition" title="Hapus varian ini">&times;</button>
        `;
        container.appendChild(row);

        // Auto focus ke input warna yang baru dibuat
        row.querySelector('input[type="text"]').focus();
    }
</script>