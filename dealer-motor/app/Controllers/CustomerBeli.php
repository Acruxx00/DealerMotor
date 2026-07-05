<?php

namespace App\Controllers;

use App\Models\MotorModel;
use App\Models\MotorWarnaModel;
use App\Models\TransaksiModel;
use App\Models\PembayaranCashModel;
use App\Models\PembayaranLeasingModel;
use App\Models\SerahTerimaModel;

class CustomerBeli extends BaseController
{
    public function index(int $motorId)
    {
        $motorModel = new MotorModel();
        $warnaModel = new MotorWarnaModel();

        $motor = $motorModel->find($motorId);

        if (!$motor || $motor['status'] != 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Motor tidak ditemukan.');
        }

        $selectedWarnaId = $this->request->getGet('warna_id');
        $listWarna = $warnaModel->where('motor_id', $motorId)->where('stok >', 0)->findAll();

        if (empty($listWarna)) {
            return redirect()->back()->with('error', 'Maaf, stok motor ini habis.');
        }

        $data = [
            'title'          => 'Beli ' . $motor['nama_motor'] . ' - MotorHub',
            'motor'          => $motor,
            'listWarna'      => $listWarna,
            'selectedWarnaId' => $selectedWarnaId,
        ];

        return view('templates/header', $data)
            . view('customer/beli', $data)
            . view('templates/footer');
    }

    public function proses(int $motorId)
    {
        $motorModel = new MotorModel();
        $warnaModel = new MotorWarnaModel();

        $motor = $motorModel->find($motorId);

        if (!$motor || $motor['status'] != 1) {
            return redirect()->to('/motor')->with('error', 'Motor tidak tersedia.');
        }

        $tipePembayaran = $this->request->getPost('tipe_pembayaran');
        $warnaId = (int) $this->request->getPost('warna_id');

        $rules = [
            'tipe_pembayaran' => 'required|in_list[cash,leasing]',
            'warna_id'        => 'required|is_natural',
            'setuju'          => 'required',
        ];

        if ($tipePembayaran === 'leasing') {
            $rules['nama_leasing'] = 'required|min_length[3]|max_length[100]';
            $rules['tenor']        = 'required|in_list[12,24,36]';
            $rules['dp']           = 'required|numeric|greater_than[0]|less_than_equal_to[' . $motor['harga'] . ']';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $warna = $warnaModel->find($warnaId);
        if (!$warna || $warna['motor_id'] != $motorId || $warna['stok'] < 1) {
            return redirect()->back()->with('error', 'Varian warna tidak tersedia atau stok habis.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $transaksiModel = new TransaksiModel();
            $kodeTransaksi = $transaksiModel->generateKode();

            $transaksiData = [
                'kode_transaksi'    => $kodeTransaksi,
                'user_id'           => session()->get('user_id'),
                'motor_id'          => $motorId,
                'warna_id'          => $warnaId,
                'tipe_pembayaran'   => $tipePembayaran,
                'total_harga'       => $motor['harga'],
                'status_transaksi'  => 'menunggu_pembayaran',
                'metode_pembelian'  => 'online',
            ];

            $transaksiId = $transaksiModel->insert($transaksiData);

            if ($tipePembayaran === 'cash') {
                $cashModel = new PembayaranCashModel();
                $cashModel->insert([
                    'transaksi_id' => $transaksiId,
                    'status'       => 'menunggu',
                    'metode'       => 'online',
                ]);
            } else {
                $dp      = (float) $this->request->getPost('dp');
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
                $dendaTelat = $cicilanTotal * 0.1; // Denda 10%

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
                    'metode'                   => 'online',
                ]);
            }

            $warnaModel->kurangiStok($warnaId);
            $motorModel->recalculateStok($motorId);

            $db->transComplete();
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal memproses pembelian.');
        }

        return redirect()->to('/customer/transaksi/' . $transaksiId)->with('success', 'Transaksi berhasil dibuat!');
    }

    public function bayar(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($transaksiId);

        if (!$transaksi || $transaksi['user_id'] != session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'bukti_transfer' => 'uploaded[bukti_transfer]|is_image[bukti_transfer]|max_size[bukti_transfer,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $file = $this->request->getFile('bukti_transfer');
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/bukti_bayar/', $newName);
        $filePath = 'uploads/bukti_bayar/' . $newName;

        if ($transaksi['tipe_pembayaran'] === 'cash') {
            (new PembayaranCashModel())->where('transaksi_id', $transaksiId)->set([
                'bukti_transfer' => $filePath,
                'status' => 'menunggu'
            ])->update();
        } else {
            (new PembayaranLeasingModel())->where('transaksi_id', $transaksiId)->set([
                'bukti_transfer' => $filePath,
                'status_leasing' => 'menunggu'
            ])->update();
        }

        $metodeBayar = $this->request->getPost('metode_bayar');
        if ($metodeBayar) {
            $transaksiModel->update($transaksiId, ['metode_bayar' => $metodeBayar]);
        }

        return redirect()->to('/customer/transaksi/' . $transaksiId)->with('success', 'Bukti berhasil diupload.');
    }

    public function tanggalSerah(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->find($transaksiId);

        if (!$transaksi || $transaksi['user_id'] != session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($transaksi['status_transaksi'] !== 'siap_serah_terima') {
            return redirect()->back()->with('error', 'Belum siap serah terima.');
        }

        $rules = [
            'tanggal'            => 'required|valid_date[Y-m-d]',
            'waktu'              => 'required',
            'metode_pengambilan' => 'required|in_list[diambil,diantar]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $tanggal = $this->request->getPost('tanggal');
        $waktu   = $this->request->getPost('waktu');
        $metode  = $this->request->getPost('metode_pengambilan');
        
        // Validasi jam operasional (08:00 - 17:00)
        $jam = date('H:i', strtotime($waktu));
        if ($jam < '08:00' || $jam > '17:00') {
            return redirect()->back()->with('error', 'Jam pengambilan harus di antara 08:00 - 17:00 WIB.');
        }

        if ($tanggal < date('Y-m-d', strtotime('+1 day'))) {
            return redirect()->back()->with('error', 'Tanggal minimal besok.');
        }

        // Hitung Ongkir jika diantar
        $ongkir = ($metode === 'diantar') ? 100000 : 0;
        
        // Ambil data transaksi lama untuk mendapatkan harga motor asli
        // Jika sebelumnya sudah ada ongkir (misal ganti jadwal), kita harus pastikan total_harga tidak double
        $currentTransaksi = $transaksiModel->find($transaksiId);
        $hargaMotorAsli = (float) $currentTransaksi['total_harga'] - (float) ($currentTransaksi['ongkir'] ?? 0);
        $totalBaru = $hargaMotorAsli + $ongkir;

        $updateData = [
            'tanggal_serah_terima' => $tanggal,
            'ongkir'               => $ongkir,
            'total_harga'          => $totalBaru
        ];

        // Handle Upload Bukti Ongkir jika ada
        $fileBukti = $this->request->getFile('bukti_bayar_ongkir');
        if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
            $newName = $fileBukti->getRandomName();
            $uploadPath = FCPATH . 'uploads/bukti_ongkir/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $fileBukti->move($uploadPath, $newName);
            $updateData['bukti_bayar_ongkir'] = 'uploads/bukti_ongkir/' . $newName;
            $updateData['status_bukti_ongkir'] = 'menunggu'; // Reset status ke menunggu saat upload ulang
        }

        // Simpan ke tabel transaksi (legacy/sync)
        $transaksiModel->update($transaksiId, $updateData);

        // Simpan ke tabel serah_terima (detail lengkap)
        $serahTerimaModel = new SerahTerimaModel();
        $serahTerimaModel->setJadwal($transaksiId, $tanggal, $waktu, $metode);

        return redirect()->to('/customer/transaksi/' . $transaksiId)->with('success', 'Jadwal serah terima berhasil disimpan.');
    }

    /**
     * Upload bukti terima motor (untuk customer)
     */
    public function uploadBuktiTerima(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($transaksiId);

        if (!$transaksi || $transaksi['user_id'] != session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $serahTerimaModel = new SerahTerimaModel();
        $serahTerima = $serahTerimaModel->getByTransaksiId($transaksiId);

        if (!$serahTerima) {
            return redirect()->back()->with('error', 'Jadwal serah terima belum ditetapkan.');
        }

        // Cek apakah status pengiriman sudah "terima" (untuk metode diantar)
        if ($serahTerima['metode_pengambilan'] === 'diantar' && ($serahTerima['status_pengiriman'] ?? 'menunggu') !== 'terima') {
            return redirect()->back()->with('error', 'Motor belum diterima. Silakan tunggu hingga status pengiriman berubah menjadi "Diterima".');
        }

        $rules = [
            'bukti_terima' => 'uploaded[bukti_terima]|is_image[bukti_terima]|max_size[bukti_terima,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $file = $this->request->getFile('bukti_terima');
        $newName = $file->getRandomName();
        
        // Buat folder jika belum ada
        $uploadPath = FCPATH . 'uploads/bukti_terima/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        
        $file->move($uploadPath, $newName);
        $filePath = 'uploads/bukti_terima/' . $newName;

        $serahTerimaModel->updateBuktiTerima($transaksiId, $filePath);

        return redirect()->to('/customer/transaksi/' . $transaksiId)->with('success', 'Bukti terima berhasil diupload.');
    }
}
