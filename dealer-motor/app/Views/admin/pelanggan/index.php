<?= $this->include('templates/view_defaults') ?>
<?php $customers = $customers ?? [];
$keyword = $keyword ?? ''; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Data Pelanggan</h1>
        <div class="flex items-center space-x-3">
            <form method="get" action="<?= base_url('/admin/pelanggan') ?>" class="flex">
                <input type="text" name="q" value="<?= esc($keyword) ?>" placeholder="Cari NIK/nama..." class="px-4 py-2.5 border border-gray-200 rounded-l-xl text-sm bg-gray-50 w-48">
                <button type="submit" class="px-4 py-2.5 bg-gray-800 text-white rounded-r-xl text-sm hover:bg-gray-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>
            <a href="<?= base_url('/admin/pelanggan/create') ?>" class="bg-primary-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-700 transition whitespace-nowrap">+ Tambah</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Nama</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">NIK</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Telepon</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Email</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Alamat</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $c): ?>
                        <tr class="border-b border-gray-50 hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium"><?= esc($c['nama_lengkap']) ?></td>
                            <td class="py-3 px-4 font-mono text-xs text-gray-600"><?= esc($c['nik']) ?></td>
                            <td class="py-3 px-4 text-gray-600"><?= esc($c['no_telepon']) ?></td>
                            <td class="py-3 px-4 text-gray-600"><?= esc($c['email']) ?></td>
                            <td class="py-3 px-4 text-gray-600 max-w-[200px]">
                                <div class="truncate"><?= esc($c['alamat']) ?></div>
                                <div class="text-[10px] text-gray-400">
                                    <?= esc($c['kelurahan'] ?? '-') ?>, <?= esc($c['kecamatan'] ?? '-') ?>, <?= esc($c['kabupaten'] ?? '-') ?>, <?= esc($c['provinsi'] ?? '-') ?>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-gray-400 text-xs"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>