<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\PembayaranCashModel;
use App\Models\PembayaranLeasingModel;
use App\Models\PdiModel;
use App\Models\SerahTerimaModel;

class OwnerTransaksi extends BaseController
{
    /**
     * Daftar semua transaksi (read-only)
     */
    public function index()
    {
        $transaksiModel = new TransaksiModel();

        // Sama seperti getWithDetails tapi dengan filter dari URL
        $builder = $transaksiModel->select(
            'transaksi.*, 
             motor.nama_motor, motor.merek, motor.tipe, motor.warna, motor.gambar as gambar_motor,
             users.nama_lengkap, users.nik, users.no_telepon, users.email'
        )
            ->join('motor', 'motor.id = transaksi.motor_id')
            ->join('users', 'users.id = transaksi.user_id');

        // Filter
        $status = $this->request->getGet('status');
        $tipe = $this->request->getGet('tipe_pembayaran');
        $metode = $this->request->getGet('metode_pembelian');

        if ($status) $builder->where('transaksi.status_transaksi', $status);
        if ($tipe) $builder->where('transaksi.tipe_pembayaran', $tipe);
        if ($metode) $builder->where('transaksi.metode_pembelian', $metode);

        $list = $builder->orderBy('transaksi.created_at', 'DESC')->findAll();

        $data = [
            'title'  => 'Transaksi - MotorHub',
            'list'   => $list,
            'filters' => [
                'status'          => $status,
                'tipe_pembayaran' => $tipe,
                'metode_pembelian' => $metode,
            ],
        ];

        return view('templates/header', $data)
            . view('owner/transaksi/index', $data)
            . view('templates/footer');
    }

    /**
     * Detail transaksi (read-only, tanpa tombol aksi)
     */
    public function detail(int $id)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($id);

        if (!$transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        // Ambil data terkait
        $pembayaranCash = [];
        $pembayaranLeasing = [];
        $pdiData = [];
        $serahTerimaData = [];

        if ($transaksi['tipe_pembayaran'] === 'cash') {
            $pembayaranCash = (new PembayaranCashModel())->getByTransaksiId($id) ?? [];
        } else {
            $pembayaranLeasing = (new PembayaranLeasingModel())->getByTransaksiId($id) ?? [];
        }

        $pdiData = (new PdiModel())->getByTransaksiId($id) ?? [];
        $serahTerimaData = (new SerahTerimaModel())->getByTransaksiId($id) ?? [];

        $data = [
            'title'             => 'Detail ' . $transaksi['kode_transaksi'] . ' - MotorHub',
            'transaksi'         => $transaksi,
            'pembayaranCash'    => $pembayaranCash,
            'pembayaranLeasing' => $pembayaranLeasing,
            'pdiData'           => $pdiData,
            'serahTerimaData'   => $serahTerimaData,
        ];

        return view('templates/header', $data)
            . view('owner/transaksi/detail', $data)
            . view('templates/footer');
    }
}
