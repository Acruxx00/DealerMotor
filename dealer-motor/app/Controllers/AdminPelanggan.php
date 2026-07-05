<?php

namespace App\Controllers;

use App\Models\UserModel;

class AdminPelanggan extends BaseController
{
    /**
     * Daftar semua customer
     */
    public function index()
    {
        $userModel = new UserModel();
        $keyword = $this->request->getGet('q');
        $customers = $keyword ? $userModel->searchCustomer($keyword) : $userModel->getCustomers();

        $data = [
            'title'     => 'Data Pelanggan - MotorHub',
            'customers' => $customers,
            'keyword'   => $keyword,
        ];

        return view('templates/header', $data)
            . view('admin/pelanggan/index', $data)
            . view('templates/footer');
    }

    /**
     * Form tambah pelanggan offline
     */
    public function create()
    {
        $data = ['title' => 'Tambah Pelanggan Offline - MotorHub'];

        return view('templates/header', $data)
            . view('admin/pelanggan/create', $data)
            . view('templates/footer');
    }

    /**
     * Simpan pelanggan offline (tanpa upload KTP, tanpa login)
     */
    public function store()
    {
        $rules = [
            'nama_lengkap' => 'required|nama_lengkap|min_length[3]|max_length[100]',
            'nik'          => 'required|nik_valid|is_unique[users.nik]',
            'no_telepon'   => 'required|telepon_valid',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'alamat'       => 'required',
            'kelurahan'    => 'required',
            'kecamatan'    => 'required',
            'kabupaten'    => 'required',
            'provinsi'     => 'required',
            'kode_pos'     => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $userModel = new UserModel();
        $password = $this->request->getPost('nik'); // Default password = NIK

        $userModel->insert([
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'nama_penerima' => $this->request->getPost('nama_lengkap'),
            'nik'           => $this->request->getPost('nik'),
            'no_telepon'    => $this->request->getPost('no_telepon'),
            'email'         => $this->request->getPost('email'),
            'alamat'        => $this->request->getPost('alamat'),
            'kelurahan'     => $this->request->getPost('kelurahan'),
            'kecamatan'     => $this->request->getPost('kecamatan'),
            'kabupaten'     => $this->request->getPost('kabupaten'),
            'provinsi'      => $this->request->getPost('provinsi'),
            'kode_pos'      => $this->request->getPost('kode_pos'),
            'password'      => $password,
            'level'         => 3,
            'aktif'         => 1,
        ]);

        return redirect()->to('/admin/pelanggan')->with('success', 'Pelanggan berhasil ditambahkan. Password default: NIK pelanggan.');
    }
}
