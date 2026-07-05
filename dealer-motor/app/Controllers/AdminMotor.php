<?php

namespace App\Controllers;

use App\Models\MotorModel;
use App\Models\MotorWarnaModel;

class AdminMotor extends BaseController
{
    public function index()
    {
        $motorModel = new MotorModel();
        $motors = $motorModel->getAll();

        $data = [
            'title'  => 'Kelola Stok Motor - MotorHub',
            'motors' => $motors,
        ];

        return view('templates/header', $data)
            . view('admin/motor/index', $data)
            . view('templates/footer');
    }

    public function create()
    {
        $data = [
            'title'     => 'Tambah Motor Baru - MotorHub',
            'motor'     => [],
            'listWarna' => [],
            'mode'      => 'create',
        ];

        return view('templates/header', $data)
            . view('admin/motor/form', $data)
            . view('templates/footer');
    }

    public function store()
    {
        $rules = [
            'nama_motor' => 'required|min_length[3]|max_length[100]',
            'merek'      => 'required|min_length[2]|max_length[50]',
            'tipe'       => 'required|in_list[Matic,Sport,Cub]',
            'tahun'      => 'required|numeric|greater_than[2015]|less_than[' . (date('Y') + 1) . ']',
            'harga'      => 'required|numeric|greater_than_equal_to[0]',
            'deskripsi'  => 'permit_empty|max_length[500]',
            'gambar'     => 'permit_empty|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]|max_size[gambar,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $gambarPath = null;
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/motor/';
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);
            $newName = $file->getRandomName();
            $file->move($uploadPath, $newName);
            $gambarPath = 'uploads/motor/' . $newName;
        }

        $motorModel = new MotorModel();
        $warnaModel = new MotorWarnaModel();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $motorId = $motorModel->insert([
                'nama_motor' => $this->request->getPost('nama_motor'),
                'merek'      => $this->request->getPost('merek'),
                'tipe'       => $this->request->getPost('tipe'),
                'tahun'      => $this->request->getPost('tahun'),
                'harga'      => $this->request->getPost('harga'),
                'stok'       => 0,
                'warna'      => '-',
                'deskripsi'  => $this->request->getPost('deskripsi'),
                'gambar'     => $gambarPath,
                'status'     => 1,
            ]);

            // PERBAIKAN: Gunakan (array) untuk memaksa menjadi array jika hanya 1 input terkirim
            $listWarna = (array) $this->request->getPost('warna');
            $listStok  = (array) $this->request->getPost('stok_warna');

            if (!empty($listWarna)) {
                for ($i = 0; $i < count($listWarna); $i++) {
                    if (!empty($listWarna[$i])) {
                        $warnaModel->insert([
                            'motor_id' => $motorId,
                            'warna'    => $listWarna[$i],
                            'stok'     => (int) ($listStok[$i] ?? 0),
                        ]);
                    }
                }
            }

            $motorModel->recalculateStok($motorId);

            $db->transComplete();
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

        return redirect()->to('/admin/motor')->with('success', 'Motor berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $motorModel = new MotorModel();
        $warnaModel = new MotorWarnaModel();

        $motor = $motorModel->find($id);

        if (!$motor) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Motor tidak ditemukan.');
        }

        $data = [
            'title'     => 'Edit Motor - MotorHub',
            'motor'     => $motor,
            'listWarna' => $warnaModel->getByMotorId($id),
            'mode'      => 'edit',
        ];

        return view('templates/header', $data)
            . view('admin/motor/form', $data)
            . view('templates/footer');
    }

    public function update(int $id)
    {
        $motorModel = new MotorModel();
        $warnaModel = new MotorWarnaModel();

        $motor = $motorModel->find($id);

        if (!$motor) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Motor tidak ditemukan.');
        }

        $rules = [
            'nama_motor' => 'required|min_length[3]|max_length[100]',
            'merek'      => 'required|min_length[2]|max_length[50]',
            'tipe'       => 'required|in_list[Matic,Sport,Cub]',
            'tahun'      => 'required|numeric|greater_than[2015]|less_than[' . (date('Y') + 1) . ']',
            'harga'      => 'required|numeric|greater_than_equal_to[0]',
            'deskripsi'  => 'permit_empty|max_length[500]',
            'gambar'     => 'permit_empty|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]|max_size[gambar,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $gambarPath = $motor['gambar'];
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($motor['gambar'] && file_exists(FCPATH . $motor['gambar'])) unlink(FCPATH . $motor['gambar']);
            $uploadPath = FCPATH . 'uploads/motor/';
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);
            $newName = $file->getRandomName();
            $file->move($uploadPath, $newName);
            $gambarPath = 'uploads/motor/' . $newName;
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $motorModel->update($id, [
                'nama_motor' => $this->request->getPost('nama_motor'),
                'merek'      => $this->request->getPost('merek'),
                'tipe'       => $this->request->getPost('tipe'),
                'tahun'      => $this->request->getPost('tahun'),
                'harga'      => $this->request->getPost('harga'),
                'deskripsi'  => $this->request->getPost('deskripsi'),
                'gambar'     => $gambarPath,
            ]);

            $warnaModel->where('motor_id', $id)->delete();

            // PERBAIKAN: Gunakan (array) untuk memaksa menjadi array jika hanya 1 input terkirim
            $listWarna = (array) $this->request->getPost('warna');
            $listStok  = (array) $this->request->getPost('stok_warna');

            if (!empty($listWarna)) {
                for ($i = 0; $i < count($listWarna); $i++) {
                    if (!empty($listWarna[$i])) {
                        $warnaModel->insert([
                            'motor_id' => $id,
                            'warna'    => $listWarna[$i],
                            'stok'     => (int) ($listStok[$i] ?? 0),
                        ]);
                    }
                }
            }

            $motorModel->recalculateStok($id);

            $db->transComplete();
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal update data: ' . $e->getMessage());
        }

        return redirect()->to('/admin/motor')->with('success', 'Motor berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $motorModel = new MotorModel();
        $warnaModel = new MotorWarnaModel();
        $motor = $motorModel->find($id);

        if (!$motor) return redirect()->back()->with('error', 'Motor tidak ditemukan.');

        // Cek apakah motor memiliki transaksi
        $db = \Config\Database::connect();
        $transactionCount = $db->table('transaksi')
            ->where('motor_id', $id)
            ->countAllResults();

        if ($transactionCount > 0) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus motor yang memiliki riwayat transaksi. Silakan hubungi administrator.');
        }

        $db->transStart();

        try {
            // Hapus file gambar jika ada
            if ($motor['gambar'] && file_exists(FCPATH . $motor['gambar'])) {
                unlink(FCPATH . $motor['gambar']);
            }

            // Hapus semua varian warna motor
            $warnaModel->where('motor_id', $id)->delete();

            // Hapus motor
            $motorModel->delete($id);

            $db->transComplete();
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal menghapus motor: ' . $e->getMessage());
        }

        return redirect()->to('/admin/motor')->with('success', 'Motor dan katalognya berhasil dihapus secara permanen.');
    }
}
