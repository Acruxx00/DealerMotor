<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\SerahTerimaModel;

class AdminSerahTerima extends BaseController
{
    /**
     * Input jadwal serah terima untuk transaksi offline
     */
    public function input(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($transaksiId);

        if (!$transaksi || $transaksi['status_transaksi'] !== 'siap_serah_terima') {
            return redirect()->back()->with('error', 'Transaksi tidak valid atau belum siap serah terima.');
        }

        $rules = [
            'tanggal'            => 'required|valid_date[Y-m-d]',
            'waktu'              => 'required',
            'metode_pengambilan' => 'required|in_list[diambil,diantar]', // Validasi metode baru
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', implode(', ', $this->validator->getErrors()));
        }

        $serahTerimaModel = new SerahTerimaModel();
        $serahTerimaModel->setJadwal(
            $transaksiId,
            $this->request->getPost('tanggal'),
            $this->request->getPost('waktu'),
            $this->request->getPost('metode_pengambilan') // Kirim data metode ke model
        );

        return redirect()->back()->with('success', 'Jadwal serah terima berhasil diinput.');
    }

    /**
     * Detail Progress PDI & Serah Terima
     */
    public function detail(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($transaksiId);

        if (!$transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data transaksi tidak ditemukan.');
        }

        $serahTerimaModel = new SerahTerimaModel();
        $serahTerima = $serahTerimaModel->getDetail($transaksiId);

        $data = [
            'title'       => 'Detail Progress & Serah Terima - MotorHub',
            'transaksi'   => $transaksi,
            'serahTerima' => $serahTerima,
        ];

        return view('templates/header', $data)
            . view('admin/serah_terima/detail', $data)
            . view('templates/footer');
    }

    /**
     * Update status pengiriman (untuk metode diantar)
     */
    public function updateStatusPengiriman(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($transaksiId);

        if (!$transaksi) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        $serahTerimaModel = new SerahTerimaModel();
        $serahTerima = $serahTerimaModel->getByTransaksiId($transaksiId);

        if (!$serahTerima || $serahTerima['metode_pengambilan'] !== 'diantar') {
            return redirect()->back()->with('error', 'Pesanan ini bukan metode pengantaran.');
        }

        // VALIDASI: Cek apakah bukti ongkir sudah valid
        if ($serahTerima['metode_pengambilan'] === 'diantar' && ($transaksi['status_bukti_ongkir'] ?? 'menunggu') !== 'valid') {
            return redirect()->back()->with('error', 'Gagal update! Bukti pembayaran ongkir belum disetujui atau ditolak.');
        }

        $statusPengiriman = $this->request->getPost('status_pengiriman');
        
        if (!in_array($statusPengiriman, ['menunggu', 'dalam_perjalanan', 'terima'])) {
            return redirect()->back()->with('error', 'Status pengiriman tidak valid.');
        }

        // PEMBATASAN: Jika status saat ini sudah 'dalam_perjalanan', hanya bisa maju ke 'terima'
        $currentStatus = $serahTerima['status_pengiriman'] ?? 'menunggu';
        
        // Definisikan urutan status yang valid
        $statusOrder = ['menunggu' => 0, 'dalam_perjalanan' => 1, 'terima' => 2];
        
        // Jika status saat ini lebih tinggi dari status baru, tolak perubahan
        if ($statusOrder[$currentStatus] > $statusOrder[$statusPengiriman]) {
            return redirect()->back()->with('error', 'Status pengiriman tidak bisa diubah mundur. Status saat ini: ' . ucfirst(str_replace('_', ' ', $currentStatus)) . '.');
        }

        $serahTerimaModel->updateStatusPengiriman($transaksiId, $statusPengiriman);

        return redirect()->back()->with('success', 'Status pengiriman berhasil diupdate.');
    }

    /**
     * Tandai pesanan sebagai selesai dan update status transaksi
     */
    public function markOrderComplete(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->getDetail($transaksiId);

        if (!$transaksi) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($transaksi['status_transaksi'] === 'selesai') {
            return redirect()->back()->with('error', 'Pesanan sudah selesai.');
        }

        $serahTerimaModel = new SerahTerimaModel();
        $serahTerima = $serahTerimaModel->getByTransaksiId($transaksiId);

        if (!$serahTerima) {
            return redirect()->back()->with('error', 'Jadwal serah terima belum ditetapkan.');
        }

        // Validasi: Jika diantar, harus sudah berstatus 'terima'
        if ($serahTerima['metode_pengambilan'] === 'diantar' && ($serahTerima['status_pengiriman'] ?? 'menunggu') !== 'terima') {
            return redirect()->back()->with('error', 'Pesanan belum dapat diselesaikan karena pengiriman belum berstatus diterima.');
        }

        // Update status serah terima menjadi selesai
        $serahTerimaModel->markOrderComplete($transaksiId);

        // Update status transaksi menjadi selesai (ini yang membuat revenue masuk)
        $transaksiModel->updateStatus($transaksiId, 'selesai');

        return redirect()->back()->with('success', 'Pesanan berhasil diselesaikan. Revenue telah tercatat.');
    }

    /**
     * Validasi bukti pembayaran ongkir
     */
    public function validasiOngkir(int $transaksiId)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->find($transaksiId);

        if (!$transaksi) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        $status = $this->request->getPost('status');
        if (!in_array($status, ['valid', 'ditolak'])) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $transaksiModel->update($transaksiId, ['status_bukti_ongkir' => $status]);

        $msg = ($status === 'valid') ? 'Bukti ongkir disetujui.' : 'Bukti ongkir ditolak.';
        return redirect()->back()->with('success', $msg);
    }
}
