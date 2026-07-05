<!-- app/Views/admin/verifikasi_index.php -->

<div class="container mt-4">
    <h2>Verifikasi Data Customer</h2>
    <hr>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-primary text-white">
            Daftar Customer Menunggu Verifikasi
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>NIK</th>
                        <th>No Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pending_users)): ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada customer yang menunggu verifikasi.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1;
                        foreach ($pending_users as $u): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($u['nama_lengkap']) ?></td>
                                <td><?= esc($u['email']) ?></td>
                                <td><?= esc($u['nik']) ?></td>
                                <td><?= esc($u['no_telepon']) ?></td>
                                <td>
                                    <!-- Tombol menuju halaman detail -->
                                    <a href="<?= base_url('admin/verifikasi/' . $u['id']) ?>" class="btn btn-sm btn-info text-white">
                                        Lihat Detail & KTP
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>