<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\PembayaranCashModel;
use App\Models\PembayaranLeasingModel;
use App\Libraries\NotificationService;

class AdminPembayaran extends BaseController
{
    /**
     * Daftar semua pembayaran yang menunggu
     */
    public function index()
    {
        $cashModel    = new PembayaranCashModel();
        $leasingModel = new PembayaranLeasingModel();

        $data = [
            'title'          => 'Validasi Pembayaran - MotorHub',
            'antrianCash'    => $cashModel->getMenunggu(),
            'antrianLeasing' => $leasingModel->getMenunggu(),
        ];

        return view('templates/header', $data)
            . view('admin/pembayaran/index', $data)
            . view('templates/footer');
    }

    /**
     * Detail pembayaran satu transaksi
     */
    public function detail(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($transaksiId);

        if (!$transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        $pembayaranCash = [];
        $pembayaranLeasing = [];

        if ($transaksi['tipe_pembayaran'] === 'cash') {
            $cashModel = new PembayaranCashModel();
            $pembayaranCash = $cashModel->getByTransaksiId($transaksiId) ?? [];
        } else {
            $leasingModel = new PembayaranLeasingModel();
            $pembayaranLeasing = $leasingModel->getByTransaksiId($transaksiId) ?? [];
        }

        $data = [
            'title'             => 'Detail Pembayaran - MotorHub',
            'transaksi'         => $transaksi,
            'pembayaranCash'    => $pembayaranCash,
            'pembayaranLeasing' => $pembayaranLeasing,
        ];

        return view('templates/header', $data)
            . view('admin/pembayaran/detail', $data)
            . view('templates/footer');
    }

    /**
     * Validasi cash: setujui atau tolak
     */
    public function validasiCash(int $transaksiId)
    {
        $aksi = $this->request->getPost('aksi'); // 'valid' atau 'tolak'

        $cashModel = new PembayaranCashModel();
        $cash = $cashModel->getByTransaksiId($transaksiId);

        if (!$cash) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        // Ubah 'tolak' menjadi 'ditolak' agar sesuai dengan ENUM di database
        if ($aksi === 'tolak') {
            $aksi = 'ditolak';
        }
        $cashModel->validasi($transaksiId, $aksi);

        $transaksiModel = new TransaksiModel();

        if ($aksi === 'valid') {
            $transaksiModel->updateStatus($transaksiId, 'pembayaran_valid');
            return redirect()->to('/admin/pembayaran')->with('success', 'Pembayaran cash divalidasi.');
        } else {
            // Tolak: status transaksi tetap menunggu, customer bisa upload ulang
            // Ambil data transaksi lengkap untuk email
            $transaksi = $transaksiModel->getDetail($transaksiId);
            
            // Kirim notifikasi email ke customer
            if (!empty($transaksi['email'])) {
                $notification = new NotificationService();
                $notification->sendPaymentRejectedNotification($transaksi);
            }
            
            return redirect()->to('/admin/pembayaran')->with('success', 'Pembayaran cash ditolak. Customer dapat upload ulang.');
        }
    }

    /**
     * Setujui leasing
     */
    public function setujuiLeasing(int $transaksiId)
    {
        $leasingModel = new PembayaranLeasingModel();
        $leasing = $leasingModel->getByTransaksiId($transaksiId);

        if (!$leasing) {
            return redirect()->back()->with('error', 'Data leasing tidak ditemukan.');
        }

        $leasingModel->setujui($transaksiId);

        $transaksiModel = new TransaksiModel();
        $transaksiModel->updateStatus($transaksiId, 'pembayaran_valid');

        return redirect()->to('/admin/pembayaran')->with('success', 'Leasing disetujui.');
    }

    /**
     * Tolak leasing
     */
    public function tolakLeasing(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $leasingModel = new PembayaranLeasingModel();
        $leasing = $leasingModel->getByTransaksiId($transaksiId);

        if (!$leasing) {
            return redirect()->back()->with('error', 'Data leasing tidak ditemukan.');
        }

        $leasingModel->tolak($transaksiId);
        // Status transaksi tetap menunggu, customer bisa upload ulang
        
        // Ambil data transaksi lengkap untuk email
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($transaksiId);
        
        // Kirim notifikasi email ke customer
        if (!empty($transaksi['email'])) {
            $notification = new NotificationService();
            $notification->sendPaymentRejectedNotification($transaksi);
        }

        return redirect()->to('/admin/pembayaran')->with('success', 'Leasing ditolak. Customer dapat upload ulang.');
    }
}
