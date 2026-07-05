<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AdminVerifikasi extends BaseController
{
    public function index()
    {
        if (session()->get('level') != 1) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $data['pending_users'] = $userModel->where('level', 3)
            ->where('status_akun', 'menunggu_verifikasi')
            ->findAll();
        $data['title'] = 'Verifikasi Customer - MotorHub';

        // UBAH BAGIAN INI: Tambahkan header dan footer
        return view('templates/header', $data)
            . view('admin/verifikasi/index', $data)
            . view('templates/footer');
    }

    public function detail(int $id)
    {
        if (session()->get('level') != 1) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $data['user'] = $userModel->find($id);

        if (!$data['user'] || $data['user']['level'] != 3 || $data['user']['status_akun'] != 'menunggu_verifikasi') {
            return redirect()->to('/admin/verifikasi')->with('error', 'Data tidak ditemukan atau sudah diproses.');
        }

        $data['title'] = 'Detail Verifikasi - MotorHub';

        // UBAH BAGIAN INI: Tambahkan header dan footer
        return view('templates/header', $data)
            . view('admin/verifikasi/detail', $data)
            . view('templates/footer');
    }

    public function approve(int $id)
    {
        if (session()->get('level') != 1) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id); // Ambil data user untuk mendapatkan email & nama

        if (!$user) {
            return redirect()->to('/admin/verifikasi')->with('error', 'User tidak ditemukan.');
        }

        // 1. Update status akun menjadi aktif (atau terverifikasi)
        // Berdasarkan logika Auth.php, selama tidak 'menunggu_verifikasi' atau 'ditolak', user bisa login.
        $userModel->update($id, [
            'status_akun' => 'aktif'
        ]);

        // 2. Kirim Email Notifikasi
        $email = \Config\Services::email();

        $email->setTo($user['email']);
        $email->setFrom('kimimaki05@gmail.com', 'MotorHub Dealer'); // Samakan dengan email di .env
        $email->setReplyTo('support@motorhub.com', 'Support MotorHub');
        $email->setSubject('Akun MotorHub Anda Telah Aktif! 🏍️');

        // Bisa pakai HTML karena di .env sudah diatur mailType = html
        $message = "
        <h2>Halo, " . esc($user['nama_lengkap']) . "!</h2>
        <p>Selamat! Data pendaftaran dan KTP Anda telah berhasil diverifikasi oleh Admin.</p>
        <p>Akun Anda sudah aktif dan Anda sudah bisa melakukan pembelian motor di <strong>MotorHub</strong>.</p>
        <br>
        <p>Silakan login sekarang di website kami.</p>
        <br>
        <p>Terima kasih,<br>Tim MotorHub</p>
    ";

        $email->setMessage($message);

        // Cek apakah email berhasil terkirim
        if ($email->send()) {
            log_message('info', 'Email verifikasi terkirim ke: ' . $user['email']);
            return redirect()->to('/admin/verifikasi')->with('success', 'Akun berhasil di-ACC & Email notifikasi terkirim.');
        } else {
            // Jika gagal kirim email, log errornya tapi tetap redirect sukses karena DB sudah berubah
            log_message('error', 'Gagal mengirim email: ' . $email->printDebugger(['headers']));
            return redirect()->to('/admin/verifikasi')->with('success', 'Akun berhasil di-ACC, tapi Email gagal terkirim. Cek .env Anda.');
        }
    }

    public function reject(int $id)
    {
        if (session()->get('level') != 1) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/admin/verifikasi')->with('error', 'User tidak ditemukan.');
        }

        // 1. Kirim Email Notifikasi Penolakan terlebih dahulu sebelum data dihapus
        $notificationService = new \App\Libraries\NotificationService();
        $notificationService->sendAccountRejectedNotification($user);

        // 2. Hapus data user dari database agar bisa daftar ulang dengan email/username yang sama
        $userModel->delete($id);

        return redirect()->to('/admin/verifikasi')->with('success', 'Registrasi ditolak, data pendaftaran dihapus & Email notifikasi terkirim.');
    }
}
