<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $data['title'] = 'Masuk - MotorHub';

        return view('templates/header', $data)
            . view('auth/login')
            . view('templates/footer');
    }

    /**
     * Proses login
     */
    public function attemptLogin()
    {
        $rules = [
            'email'    => [
                'label' => 'Email',
                'rules' => 'required|valid_email',
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[8]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(', ', $this->validator->getErrors()));
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        // Cek user ada dan password benar
        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password salah.');
        }

        // =============================================
        // CEK STATUS AKUN (VERIFIKASI KTP)
        // HANYA BERLAKU UNTUK CUSTOMER (LEVEL 3)
        // =============================================
        if ($user['level'] == 3 && isset($user['status_akun'])) {
            if ($user['status_akun'] === 'menunggu_verifikasi') {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Akun Anda belum diverifikasi oleh Admin. Harap tunggu proses validasi data KTP.');
            }

            if ($user['status_akun'] === 'ditolak') {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Registrasi Anda ditolak. Hubungi customer service untuk informasi lebih lanjut.');
            }
        }

        // Cek jika akun dinonaktifkan secara manual oleh admin (field aktif)
        // Ini berlaku untuk semua level (Admin, Staff, Customer)
        if (isset($user['aktif']) && $user['aktif'] != 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun Anda dinonaktifkan. Hubungi admin.');
        }
        // =============================================

        // Set session data
        $sessionData = [
            'logged_in'    => true,
            'user_id'      => $user['id'],
            'nama_lengkap' => $user['nama_lengkap'],
            'email'        => $user['email'],
            'level'        => $user['level'],
            'nik'          => $user['nik'],
            'no_telepon'   => $user['no_telepon'],
        ];

        session()->set($sessionData);

        // Log activity
        log_message('info', 'User logged in: ' . $user['email'] . ' (Level ' . $user['level'] . ')');

        return redirect()->to('/dashboard')
            ->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
    }

    /**
     * Tampilkan halaman register
     */
    public function register()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $data['title'] = 'Daftar Akun - MotorHub';

        return view('templates/header', $data)
            . view('auth/register')
            . view('templates/footer');
    }

    /**
     * Proses register customer
     * Validasi ketat sesuai spesifikasi:
     * - Nama: hanya huruf & spasi
     * - NIK: tepat 16 digit angka
     * - Telepon: 12-14 digit angka
     * - Alamat: huruf, angka, maks 100 karakter
     * - Foto KTP: harus gambar, divalidasi rasio
     */
    public function attemptRegister()
    {
        $rules = [
            'nama_lengkap'     => [
                'label' => 'Nama Lengkap',
                'rules' => 'required|nama_lengkap|min_length[3]|max_length[100]',
            ],
            'nik'              => [
                'label' => 'NIK',
                'rules' => 'required|nik_valid|is_unique[users.nik]',
                'errors' => [
                    'is_unique' => 'NIK sudah terdaftar. Silakan login atau gunakan NIK lain.',
                ],
            ],
            'no_telepon'       => [
                'label' => 'Nomor Telepon',
                'rules' => 'required|telepon_valid',
            ],
            'email'            => [
                'label' => 'Email',
                'rules' => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'is_unique' => 'Email sudah terdaftar. Silakan login atau gunakan email lain.',
                ],
            ],
            'alamat'           => [
                'label' => 'Alamat',
                'rules' => 'required',
            ],
            'kelurahan'        => [
                'label' => 'Kelurahan',
                'rules' => 'required',
            ],
            'kecamatan'        => [
                'label' => 'Kecamatan',
                'rules' => 'required',
            ],
            'kabupaten'        => [
                'label' => 'Kabupaten',
                'rules' => 'required',
            ],
            'provinsi'         => [
                'label' => 'Provinsi',
                'rules' => 'required',
            ],
            'kode_pos'         => [
                'label' => 'Kode Pos',
                'rules' => 'required',
            ],
            'password'         => [
                'label' => 'Password',
                'rules' => 'required|min_length[8]',
                'errors' => [
                    'min_length' => 'Password minimal 8 karakter.',
                ],
            ],
            'password_confirm' => [
                'label' => 'Konfirmasi Password',
                'rules' => 'required|matches[password]',
                'errors' => [
                    'matches' => 'Konfirmasi password tidak cocok.',
                ],
            ],
            'foto_ktp'         => [
                'label' => 'Foto KTP',
                'rules' => 'uploaded[foto_ktp]|is_image[foto_ktp]|mime_in[foto_ktp,image/jpg,image/jpeg,image/png]|max_size[foto_ktp,2048]',
                'errors' => [
                    'uploaded'  => 'Foto KTP wajib diupload.',
                    'is_image'  => 'File yang diupload bukan gambar.',
                    'mime_in'   => 'Format gambar hanya boleh JPG, JPEG, atau PNG.',
                    'max_size'  => 'Ukuran foto maksimal 2MB.',
                ],
            ],
            'ktp_declaration'  => [
                'label' => 'Pernyataan KTP',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Anda harus mencentang pernyataan bahwa foto yang diupload adalah KTP asli.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(', ', $this->validator->getErrors()));
        }

        // =============================================
        // VALIDASI TAMBAHAN: Cek apakah gambar adalah KTP
        // Menggunakan pendekatan heuristik rasio gambar
        // acrux
        // Rasio KTP standar: 85.6mm x 53.98mm ≈ 1.586:1
        // Toleransi: 1.2 - 2.0 (untuk foto yang miring/crop)
        // =============================================
        $file = $this->request->getFile('foto_ktp');

        if ($file->isValid() && !$file->hasMoved()) {
            $imageInfo = @getimagesize($file->getTempName());

            if ($imageInfo !== false) {
                $width  = $imageInfo[0];
                $height = $imageInfo[1];
                $ratio  = $width / $height;

                // Cek resolusi minimum
                if ($width < 400 || $height < 250) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Resolusi gambar terlalu rendah. Upload foto KTP dengan resolusi minimal 400x250 pixel.');
                }

                // Cek rasio gambar (KTP adalah kartu landscape)
                if ($ratio < 1.2 || $ratio > 2.5) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Rasio gambar tidak sesuai dengan format KTP. Pastikan Anda mengupload foto KTP (kartu identitas) dalam posisi landscape/mendatar.');
                }
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'File gambar tidak dapat dibaca. Silakan upload ulang foto KTP Anda.');
            }
        }

        // =============================================
        // Upload foto KTP ke folder public/uploads/ktp/
        // =============================================
        $uploadPath = FCPATH . 'uploads/ktp/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadPath, $newName);
        $fotoKtpPath = 'uploads/ktp/' . $newName;

        // =============================================
        // Simpan data user ke database
        // =============================================
        $userModel = new UserModel();

        $userData = [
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
            'password'      => $this->request->getPost('password'),
            'level'         => 3, // Customer
            'gambar_ktp'    => $fotoKtpPath, // Sesuai SQL alter table di step 1
            'aktif'         => 1,
            'status_akun'   => 'menunggu_verifikasi', // STATUS BARU: Menunggu ACC Admin
        ];

        $insertId = $userModel->insert($userData);

        if (!$insertId) {
            // Hapus file yang sudah diupload jika insert gagal
            if (file_exists(FCPATH . $fotoKtpPath)) {
                unlink(FCPATH . $fotoKtpPath);
            }
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat akun. Silakan coba lagi.');
        }

        log_message('info', 'New customer registered: ' . $userData['email'] . ' (NIK: ' . $userData['nik'] . ') - Waiting verification');

        return redirect()->to('/login')
            ->with('success', 'Pendaftaran berhasil! Data Anda sedang kami verifikasi. Anda akan mendapat notifikasi email setelah akun disetujui oleh Admin.');
    }

    /**
     * Proses logout
     */
    public function logout()
    {
        $nama = session()->get('nama_lengkap');
        log_message('info', 'User logged out: ' . $nama);

        // Hapus semua data session
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Anda telah berhasil keluar.');
    }
}
