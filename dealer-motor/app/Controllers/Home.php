<?php

namespace App\Controllers;

use App\Models\MotorModel;
use App\Models\TransaksiModel;

class Home extends BaseController
{
    /**
     * Halaman utama / Beranda
     */
    public function index()
    {
        // Redirect ke dashboard jika user sudah login
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        $data = [
            'title'          => 'MotorHub - Dealer Motor Terpercaya',
            'featuredMotors' => [],
            'motors'         => [],
            'stats'          => [
                'total_motor'     => 0,
                'total_stok'      => 0,
                'transaksi_bulan' => 0,
                'merek_list'      => [],
            ],
        ];

        try {
            $motorModel = new MotorModel();
            $motors     = $motorModel->getAvailable();

            $data['motors']         = $motors;
            $data['featuredMotors'] = array_slice($motors, 0, 6);
            $data['stats']['total_motor'] = $motorModel->countActive();
            $data['stats']['total_stok']  = $motorModel->totalStok();
            $data['stats']['merek_list'] = $motorModel->getMerekList();

            $transaksiModel = new TransaksiModel();
            $data['stats']['transaksi_bulan'] = $transaksiModel->countThisMonth();
        } catch (\Exception $e) {
            // Jika database belum siap, tetap tampilkan halaman dengan data kosong
            log_message('error', 'Home index error: ' . $e->getMessage());
        }

        return view('templates/header', $data)
            . view('home/index', $data)
            . view('templates/footer');
    }
}
