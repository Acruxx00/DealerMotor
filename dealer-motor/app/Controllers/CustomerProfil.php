<?php

namespace App\Controllers;

use App\Models\UserModel;

class CustomerProfil extends BaseController
{
    /**
     * Tampilkan profil
     */
    public function index()
    {
        $userModel = new UserModel();
        $user = $userModel->find(session()->get('user_id'));

        $data = [
            'title' => 'Profil Saya - MotorHub',
            'user'  => $user ?? [],
        ];

        return view('templates/header', $data)
            . view('customer/profil', $data)
            . view('templates/footer');
    }

    /**
     * Update profil (nama, telepon, alamat saja — NIK & email tidak bisa diubah)
     */
    public function update()
    {
        $rules = [
            'nama_penerima' => [
                'label' => 'Nama Penerima',
                'rules' => 'required|min_length[3]|max_length[100]',
            ],
            'no_telepon' => [
                'label' => 'Nomor Telepon',
                'rules' => 'required|telepon_valid',
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'required|valid_email',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(', ', $this->validator->getErrors()));
        }

        $userModel = new UserModel();
        $userModel->update(session()->get('user_id'), [
            'nama_penerima' => $this->request->getPost('nama_penerima'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'email'        => $this->request->getPost('email'),
        ]);

        // Update session
        session()->set('no_telepon', $this->request->getPost('no_telepon'));
        session()->set('email', $this->request->getPost('email'));

        return redirect()->to('/customer/profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
