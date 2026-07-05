<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\PdiModel;
use App\Libraries\NotificationService; // Import Library Notifikasi

class GudangPDI extends BaseController
{
    /**
     * Checklist PDI — definisi sekali, dipakai di form & submit
     */
    private function getChecklist(): array
    {
        return [
            'body' => [
                'Tidak ada goresan atau lecet pada body',
                'Cat body tidak mengelupas',
                'Dempul body rata dan halus',
                'Warna body sesuai spesifikasi',
                'Stiker dan label terpasang benar',
                'Spion tidak retak dan berfungsi',
                'Jok bersih, tidak sobek, busa normal',
                'Tangki bahan bakar tidak penyok',
                'Cover tangki terpasang dengan benar',
                'Fairing dan knalpot terpasang benar',
            ],
            'rangka' => [
                'Tidak ada karat pada rangka',
                'Lasan rangka rapi dan rata',
                'Baut dan mur terpasang kencang',
                'Nomor rangka sesuai dokumen',
                'Suspensi depan berfungsi baik',
                'Suspensi belakang berfungsi baik',
                'Ban tidak botak, sesuai spesifikasi',
                'Tekanan ban sesuai standar',
                'Velg tidak cacat',
                'Chain/belt terpasang benar dan tegang',
                'Standar samping tengah berfungsi baik',
            ],
            'listrik' => [
                'Lampu depan menyala normal',
                'Lampu belakang menyala normal',
                'Lampu sein kiri menyala normal',
                'Lampu sein kanan menyala normal',
                'Lampu rem menyala normal',
                'Klakson berfungsi baik',
                'Speedometer berfungsi baik',
                'Indikator dashboard menyala normal',
                'Starter berfungsi baik',
                'Soket pengisian daya berfungsi baik',
                'Kunci kontak berfungsi baik',
                'Kabel listrik tidak terkelupas',
            ],
            'mesin' => [
                'Suara mesin normal saat idle',
                'Suara mesin normal saat digas',
                'Tidak ada kebocoran oli',
                'Level oli mesin sesuai standar',
                'Tidak ada kebocoran bahan bakar',
                'Tangki bahan bakar tidak bocor',
                'Gas throttle berfungsi halus',
                'Rem depan berfungsi baik',
                'Rem belakang berfungsi baik',
                'Kopling / CVT berfungsi baik',
                'Filter udara bersih',
                'Busi dalam kondisi baik',
                'Aki terisi penuh dan berfungsi',
                'Tarikan gas responsif',
                'Tidak ada asap abnormal dari knalpot',
            ],
        ];
    }

    /**
     * Daftar transaksi yang perlu PDI
     * Termasuk yang gagal (perlu diulang)
     */
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $pdiModel = new PdiModel();

        // Ambil transaksi yang status-nya pembayaran_valid atau pdi (gagal)
        $db = \Config\Database::connect();
        $list = $db->table('transaksi')
            ->select('transaksi.*, motor.nama_motor, motor.merek, motor.tipe, motor.warna, motor.tahun, users.nama_lengkap, users.nik')
            ->join('motor', 'motor.id = transaksi.motor_id')
            ->join('users', 'users.id = transaksi.user_id')
            ->whereIn('transaksi.status_transaksi', ['pembayaran_valid', 'pdi'])
            ->orderBy('transaksi.created_at', 'ASC')
            ->get()->getResultArray();

        // Tambahkan info PDI ke setiap item
        foreach ($list as &$item) {
            $pdi = $pdiModel->getByTransaksiId($item['id']);
            $item['pdi'] = $pdi;
        }
        unset($item);

        $data = [
            'title' => 'PDI - MotorHub',
            'list'  => $list,
        ];

        return view('templates/header', $data)
            . view('gudang/pdi/index', $data)
            . view('templates/footer');
    }

    /**
     * Form pengisian PDI
     */
    public function form(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $pdiModel = new PdiModel();

        $transaksi = $transaksiModel->getDetail($transaksiId);
        if (!$transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        if (!in_array($transaksi['status_transaksi'], ['pembayaran_valid', 'pdi'])) {
            return redirect()->to('/gudang/pdi')->with('error', 'Transaksi ini tidak memerlukan PDI.');
        }

        // Ambil data PDI yang sudah ada (jika ulangan)
        $existingPdi = $pdiModel->getByTransaksiId($transaksiId);

        $data = [
            'title'     => 'PDI - ' . $transaksi['nama_motor'] . ' - MotorHub',
            'transaksi' => $transaksi,
            'checklist' => $this->getChecklist(),
            'existingPdi' => $existingPdi,
        ];

        return view('templates/header', $data)
            . view('gudang/pdi/form', $data)
            . view('templates/footer');
    }

    /**
     * Submit hasil PDI
     */
    public function submit(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $pdiModel = new PdiModel();
        $checklist = $this->getChecklist();

        // Gunakan getDetail() agar data user (email) ikut terambil untuk notifikasi
        $transaksi = $transaksiModel->getDetail($transaksiId);
        if (!$transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        if (!in_array($transaksi['status_transaksi'], ['pembayaran_valid', 'pdi'])) {
            return redirect()->to('/gudang/pdi')->with('error', 'Transaksi ini tidak memerlukan PDI.');
        }

        // Kumpulkan hasil checklist dari POST
        $pdiData = [];
        $allPass = true;

        foreach ($checklist as $kategori => $items) {
            $kategoriData = [];
            foreach ($items as $index => $itemText) {
                $fieldName = 'pdi_' . $kategori . '_' . $index;
                $checked = $this->request->getPost($fieldName) === '1';

                $kategoriData[] = [
                    'item'   => $itemText,
                    'status' => $checked,
                ];

                if (!$checked) {
                    $allPass = false;
                }
            }
            $pdiData[$kategori] = $kategoriData;
        }

        $catatan = $this->request->getPost('catatan');
        $pdiStatus = $allPass ? 'lulus' : 'gagal';

        // Simpan/update PDI
        $existingPdi = $pdiModel->getByTransaksiId($transaksiId);
        $saveData = [
            'body'    => json_encode($pdiData['body']),
            'rangka'  => json_encode($pdiData['rangka']),
            'listrik' => json_encode($pdiData['listrik']),
            'mesin'   => json_encode($pdiData['mesin']),
            'catatan' => $catatan,
            'status'  => $pdiStatus,
        ];

        if ($existingPdi) {
            $pdiModel->update($existingPdi['id'], $saveData);
        } else {
            $saveData['transaksi_id'] = $transaksiId;
            $pdiModel->insert($saveData);
        }

        // Update status transaksi
        if ($allPass) {
            $transaksiModel->update($transaksiId, ['status_transaksi' => 'siap_serah_terima']);

            // ==========================================
            // KIRIM NOTIFIKASI EMAIL KE CUSTOMER
            // ==========================================
            if (!empty($transaksi['email'])) {
                $notification = new NotificationService();
                // Cukup kirim $transaksi, karena data customer sudah ada di dalamnya (hasil join)
                $notification->sendPdiNotification($transaksi);
            }
            // ==========================================

            return redirect()->to('/gudang/pdi')->with('success', 'PDI lulus! Transaksi siap serah terima. Notifikasi email terkirim ke customer.');
        } else {
            // Jika PDI gagal, kembalikan status ke 'pembayaran_valid' agar masuk kembali ke antrian menunggu PDI
            $transaksiModel->update($transaksiId, ['status_transaksi' => 'pembayaran_valid']);
            return redirect()->to('/gudang/pdi')->with('warning', 'PDI gagal. Beberapa item tidak lulus. Transaksi dikembalikan ke antrian menunggu PDI untuk diulang.');
        }
    }
}
