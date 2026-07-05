<?= $this->include('templates/view_defaults') ?>
<?php
$motors = $motors ?? [];
if (!function_exists('_rp')) {
    function _rp(float $a): string
    {
        return 'Rp ' . number_format($a, 0, ',', '.');
    }
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Kelola Stok Motor</h1>
        <a href="<?= base_url('/admin/motor/create') ?>" class="bg-primary-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-primary-700 transition">
            + Tambah Motor
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Motor</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Tipe</th>
                        <th class="text-left py-3 px-4 text-gray-500 font-medium">Tahun</th>

                        <th class="text-right py-3 px-4 text-gray-500 font-medium">Harga</th>
                        <th class="text-center py-3 px-4 text-gray-500 font-medium">Stok</th>
                        <th class="text-center py-3 px-4 text-gray-500 font-medium">Status</th>
                        <th class="text-center py-3 px-4 text-gray-500 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($motors as $m): ?>
                        <tr class="border-b border-gray-50 hover:bg-gray-50 <?= $m['status'] == 0 ? 'opacity-50' : '' ?>">
                            <td class="py-3 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-8 bg-gray-100 rounded overflow-hidden flex-shrink-0">
                                        <?php if (!empty($m['gambar']) && file_exists(FCPATH . $m['gambar'])): ?>
                                            <img src="<?= base_url($m['gambar']) ?>" alt="" class="w-full h-full object-cover">
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900"><?= esc($m['nama_motor']) ?></p>
                                        <p class="text-xs text-gray-400"><?= esc($m['merek']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-gray-600"><?= esc($m['tipe']) ?></td>
                            <td class="py-3 px-4 text-gray-600"><?= $m['tahun'] ?></td>

                            <td class="py-3 px-4 text-right font-medium"><?= _rp((float) $m['harga']) ?></td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-bold <?= $m['stok'] > 0 ? 'text-gray-900' : 'text-red-500' ?>"><?= $m['stok'] ?></span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="text-xs font-semibold px-2 py-0.5 rounded <?= $m['status'] == 1 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                    <?= $m['status'] == 1 ? 'Aktif' : 'Stok Habis' ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center space-x-1">
                                    <a href="<?= base_url('/admin/motor/edit/' . $m['id']) ?>" class="text-xs bg-blue-50 text-blue-600 px-2.5 py-1.5 rounded-lg hover:bg-blue-100 font-medium">Edit</a>
                                    <form method="post" action="<?= base_url('/admin/motor/delete/' . $m['id']) ?>" onsubmit="return confirm('Hapus motor ini secara permanen? Data motor, katalog, dan gambar akan dihapus dan tidak dapat dipulihkan.')">
                                        <button type="submit" class="text-xs bg-red-50 text-red-600 px-2.5 py-1.5 rounded-lg hover:bg-red-100 font-medium">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>