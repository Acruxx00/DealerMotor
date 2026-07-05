<?php

namespace App\Controllers;

use App\Models\MotorModel;
use App\Models\MotorWarnaModel; // Tambahan untuk multi-warna
use App\Models\TransaksiModel;
use App\Models\PembayaranCashModel;
use App\Models\PembayaranLeasingModel;
use App\Models\UserModel;

class AdminTransaksiOffline extends BaseController
{
    /**
     * Daftar transaksi offline
     */
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $db = \Config\Database::connect();

        // Diubah: Join ke motor_warna untuk mendapatkan nama warna spesifik yang dibeli
        $list = $db->table('transaksi')
            ->select('transaksi.*, motor.nama_motor, motor.merek, motor_warna.warna, users.nama_lengkap, users.nik')
            ->join('motor', 'motor.id = transaksi.motor_id')
            ->join('users', 'users.id = transaksi.user_id')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left') // Left join agar data lama tanpa warna tetap muncul
            ->where('transaksi.metode_pembelian', 'offline')
            ->orderBy('transaksi.created_at', 'DESC')
            ->get()->getResultArray();

        $data = [
            'title' => 'Transaksi Offline - MotorHub',
            'list'  => $list,
        ];

        return view('templates/header', $data)
            . view('admin/transaksi_offline/index', $data)
            . view('templates/footer');
    }

    /**
     * Form buat transaksi offline
     */
    public function create()
    {
        $userModel  = new UserModel();
        $motorModel = new MotorModel();

        $data = [
            'title'   => 'Buat Transaksi Offline - MotorHub',
            'customers' => $userModel->getCustomers(),
            'motors'    => $motorModel->getAvailable(),
        ];

        return view('templates/header', $data)
            . view('admin/transaksi_offline/create', $data)
            . view('templates/footer');
    }

    /**
     * Simpan transaksi offline
     */
    public function store()
    {
        $rules = [
            'user_id'          => 'required|is_natural|is_not_unique[users.id]',
            'motor_id'         => 'required|is_natural',
            'warna_id'         => 'required|is_natural', // Tambahan validasi warna
            'tipe_pembayaran'  => 'required|in_list[cash,leasing]',
        ];

        if ($this->request->getPost('tipe_pembayaran') === 'leasing') {
            $rules['nama_leasing'] = 'required|min_length[3]|max_length[100]';
            $rules['tenor']        = 'required|in_list[12,24,36]';
            $rules['dp']           = 'required|numeric|greater_than[0]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $motorId = (int) $this->request->getPost('motor_id');
        $warnaId = (int) $this->request->getPost('warna_id'); // Ambil ID Warna

        $motorModel = new MotorModel();
        $warnaModel = new MotorWarnaModel();

        $motor = $motorModel->find($motorId);
        $warna = $warnaModel->find($warnaId);

        // Validasi motor dan stok varian warna
        if (!$motor || !$warna || $warna['motor_id'] != $motorId || $warna['stok'] < 1) {
            return redirect()->back()->with('error', 'Motor atau varian warna tidak tersedia / stok habis.');
        }

        $userId = (int) $this->request->getPost('user_id');
        $tipePembayaran = $this->request->getPost('tipe_pembayaran');
        $dp = $tipePembayaran === 'leasing' ? (float) $this->request->getPost('dp') : 0;

        // LOGIKA: Cash langsung valid, Leasing harus menunggu persetujuan
        $statusAwal = ($tipePembayaran === 'cash') ? 'pembayaran_valid' : 'menunggu_pembayaran';

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $transaksiModel = new TransaksiModel();
            $transaksiId = $transaksiModel->insert([
                'kode_transaksi'    => $transaksiModel->generateKode(),
                'user_id'           => $userId,
                'motor_id'          => $motorId,
                'warna_id'          => $warnaId, // Simpan ID Warna ke transaksi
                'tipe_pembayaran'   => $tipePembayaran,
                'total_harga'       => $motor['harga'],
                'status_transaksi'  => $statusAwal,
                'metode_pembelian'  => 'offline',
            ]);

            if ($tipePembayaran === 'cash') {
                $cashModel = new PembayaranCashModel();
                $cashModel->createOffline($transaksiId);
            } else {
                $tenor   = (int) $this->request->getPost('tenor');
                $sisa    = $motor['harga'] - $dp;
                
                // Simulasi Leasing dengan biaya tambahan berdasarkan tenor
                $persentaseBiayaTambahan = 0;
                if ($tenor === 12) {
                    $persentaseBiayaTambahan = 0.20; // 20% untuk 1 tahun
                } elseif ($tenor === 24) {
                    $persentaseBiayaTambahan = 0.30; // 30% untuk 2 tahun
                } elseif ($tenor === 36) {
                    $persentaseBiayaTambahan = 0.40; // 40% untuk 3 tahun
                }
                
                $cicilanPokok = $sisa / $tenor;
                $biayaTambahanPerBulan = $cicilanPokok * $persentaseBiayaTambahan;
                $cicilanTotal = $cicilanPokok + $biayaTambahanPerBulan;
                $totalBiayaLeasing = ($cicilanTotal * $tenor) + $dp;
                $dendaTelat = $cicilanTotal * 0.1;

                $leasingModel = new PembayaranLeasingModel();
                $leasingModel->insert([
                    'transaksi_id'             => $transaksiId,
                    'nama_leasing'             => $this->request->getPost('nama_leasing'),
                    'tenor'                    => $tenor,
                    'dp'                       => $dp,
                    'cicilan_per_bulan'        => $cicilanTotal,
                    'biaya_tambahan_per_bulan' => $biayaTambahanPerBulan,
                    'total_biaya_leasing'      => $totalBiayaLeasing,
                    'denda_telat'              => $dendaTelat,
                    'status_leasing'           => 'menunggu',
                    'metode'                   => 'offline',
                ]);
            }

            // KURANGI STOK: Kurangi di tabel varian warna, lalu update total di tabel motor
            $warnaModel->kurangiStok($warnaId);
            $motorModel->recalculateStok($motorId);

            $db->transComplete();
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'AdminTransaksiOffline::store error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal membuat transaksi. ' . $e->getMessage());
        }

        return redirect()->to('/admin/transaksi-offline')->with('success', 'Transaksi offline berhasil dibuat.');
    }
}
