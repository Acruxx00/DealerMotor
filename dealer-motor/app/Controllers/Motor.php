<?php

namespace App\Controllers;

use App\Models\MotorModel;
use App\Models\MotorWarnaModel; // Tambahan untuk multi-warna

class Motor extends BaseController
{
    /**
     * Halaman katalog motor dengan filter & pencarian
     */
    public function index()
    {
        $motorModel = new MotorModel();

        // Ambil parameter filter dari URL
        $q          = $this->request->getGet('q');
        $merek      = $this->request->getGet('merek');
        $tipe       = $this->request->getGet('tipe');
        $minHarga   = $this->request->getGet('min_harga');
        $maxHarga   = $this->request->getGet('max_harga');
        $sort       = $this->request->getGet('sort') ?? 'terbaru';

        // Query dasar: motor aktif dengan stok
        $builder = $motorModel->where('status', 1)
            ->where('stok >', 0);

        // Filter pencarian
        if ($q) {
            $builder->groupStart()
                ->like('nama_motor', $q)
                ->orLike('merek', $q)
                ->orLike('tipe', $q)
                ->groupEnd();
        }

        // Filter merek
        if ($merek) {
            $builder->where('merek', $merek);
        }

        // Filter tipe
        if ($tipe) {
            $builder->where('tipe', $tipe);
        }

        // Filter rentang harga
        if ($minHarga) {
            $builder->where('harga >=', (int) $minHarga);
        }
        if ($maxHarga) {
            $builder->where('harga <=', (int) $maxHarga);
        }

        // Sorting
        switch ($sort) {
            case 'termurah':
                $builder->orderBy('harga', 'ASC');
                break;
            case 'termahal':
                $builder->orderBy('harga', 'DESC');
                break;
            case 'nama_az':
                $builder->orderBy('nama_motor', 'ASC');
                break;
            case 'stok_terbanyak':
                $builder->orderBy('stok', 'DESC');
                break;
            case 'terbaru':
            default:
                $builder->orderBy('created_at', 'DESC');
                break;
        }

        $motors = $builder->findAll();

        // Data untuk dropdown filter
        $merekList = $motorModel->getMerekList();
        $tipeList  = $motorModel->getTipeList();

        $data = [
            'title'     => 'Katalog Motor - MotorHub',
            'motors'    => $motors,
            'merekList' => $merekList,
            'tipeList'  => $tipeList,
            'filters'   => [
                'q'         => $q,
                'merek'     => $merek,
                'tipe'      => $tipe,
                'min_harga' => $minHarga,
                'max_harga' => $maxHarga,
                'sort'      => $sort,
            ],
        ];

        return view('templates/header', $data)
            . view('motor/catalog', $data)
            . view('templates/footer');
    }

    /**
     * Halaman detail satu motor
     */
    public function detail(int $id)
    {
        $motorModel = new MotorModel();
        $warnaModel = new MotorWarnaModel(); // Instansiasi model warna

        $motor = $motorModel->where('id', $id)
            ->where('status', 1)
            ->first();

        if (!$motor) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Motor tidak ditemukan.');
        }

        // Ambil varian warna untuk motor ini
        $listWarna = $warnaModel->getByMotorId($id);

        // Ambil motor terkait (merek sama, id berbeda)
        $relatedMotors = $motorModel->where('merek', $motor['merek'])
            ->where('id !=', $id)
            ->where('status', 1)
            ->where('stok >', 0)
            ->limit(4)
            ->findAll();

        // Cek apakah user sudah login sebagai customer
        $isCustomer = false;
        if (session()->get('logged_in') && session()->get('level') == 3) {
            $isCustomer = true;
        }

        $data = [
            'title'         => $motor['nama_motor'] . ' - MotorHub',
            'motor'         => $motor,
            'listWarna'     => $listWarna, // Kirim data warna ke view
            'relatedMotors' => $relatedMotors,
            'isCustomer'    => $isCustomer,
        ];

        return view('templates/header', $data)
            . view('motor/detail', $data)
            . view('templates/footer');
    }
}
