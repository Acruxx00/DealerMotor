<?php

namespace App\Controllers;

use App\Models\SerahTerimaModel;

class GudangSerahTerima extends BaseController
{
    /**
     * Daftar semua serah terima
     */
    public function index()
    {
        $serahTerimaModel = new SerahTerimaModel();
        $list = $serahTerimaModel->getAllWithDetails();

        $data = [
            'title' => 'Serah Terima - MotorHub',
            'list'  => $list,
        ];

        return view('templates/header', $data)
            . view('gudang/serah_terima/index', $data)
            . view('templates/footer');
    }

    /**
     * Detail serah terima
     */
    public function detail(int $transaksiId)
    {
        $serahTerimaModel = new SerahTerimaModel();
        $detail = $serahTerimaModel->getDetail($transaksiId);

        if (!$detail) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data serah terima tidak ditemukan.');
        }

        $data = [
            'title'  => 'Detail Serah Terima - MotorHub',
            'detail' => $detail,
        ];

        return view('templates/header', $data)
            . view('gudang/serah_terima/detail', $data)
            . view('templates/footer');
    }

    /**
     * Terima & selesaikan serah terima
     */
    public function terima(int $transaksiId)
    {
        $serahTerimaModel = new SerahTerimaModel();
        $serahTerimaModel->selesaikan($transaksiId);

        return redirect()->to('/gudang/serah-terima')->with('success', 'Serah terima berhasil diselesaikan.');
    }

    /**
     * Tolak serah terima
     */
    public function tolak(int $transaksiId)
    {
        $serahTerimaModel = new SerahTerimaModel();
        $existing = $serahTerimaModel->getByTransaksiId($transaksiId);

        if ($existing) {
            $serahTerimaModel->update($existing['id'], ['status' => 'dibatalkan']);
        }

        return redirect()->to('/gudang/serah-terima')->with('success', 'Serah terima ditolak.');
    }
}
