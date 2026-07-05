<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\PembayaranCashModel;
use App\Models\PembayaranLeasingModel;
use App\Models\PdiModel;
use App\Models\SerahTerimaModel;

class CustomerTransaksi extends BaseController
{
    /**
     * Daftar semua transaksi customer
     */
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $userId = session()->get('user_id');
        $transaksiList = $transaksiModel->getByUser($userId);

        $data = [
            'title'         => 'Transaksi Saya - MotorHub',
            'transaksiList' => $transaksiList,
        ];

        return view('templates/header', $data)
            . view('customer/transaksi', $data)
            . view('templates/footer');
    }

    /**
     * Detail transaksi + form aksi sesuai status
     */
    public function detail(int $id)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($id);

        // Cek kepemilikan transaksi
        if (!$transaksi || $transaksi['user_id'] != session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        // Ambil data terkait berdasarkan tipe pembayaran
        $pembayaranCash = [];
        $pembayaranLeasing = [];

        if ($transaksi['tipe_pembayaran'] === 'cash') {
            $cashModel = new PembayaranCashModel();
            $pembayaranCash = $cashModel->getByTransaksiId($id) ?? [];
        } else {
            $leasingModel = new PembayaranLeasingModel();
            $pembayaranLeasing = $leasingModel->getByTransaksiId($id) ?? [];
        }

        // Ambil data PDI & Serah Terima
        $pdiModel = new PdiModel();
        $pdiData = $pdiModel->getByTransaksiId($id) ?? [];

        $serahTerimaModel = new SerahTerimaModel();
        $serahTerimaData = $serahTerimaModel->getByTransaksiId($id) ?? [];

        $data = [
            'title'             => 'Detail ' . $transaksi['kode_transaksi'] . ' - MotorHub',
            'transaksi'         => $transaksi,
            'pembayaranCash'    => $pembayaranCash,
            'pembayaranLeasing' => $pembayaranLeasing,
            'pdiData'           => $pdiData,
            'serahTerimaData'   => $serahTerimaData,
        ];

        // Gunakan view customer detail yang sudah ada tapi perlu kita perbaiki sedikit
        return view('templates/header', $data)
            . view('customer/transaksi_detail', $data)
            . view('templates/footer');
    }
}
