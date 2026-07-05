<?php

namespace App\Models;

use CodeIgniter\Model;

class SerahTerimaModel extends Model
{
    protected $table         = 'serah_terima';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'transaksi_id',
        'tanggal',
        'waktu',
        'metode_pengambilan',
        'status',
        'status_pengiriman',
        'bukti_terima',
        'keterangan'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * Ambil data serah terima berdasarkan transaksi_id
     */
    public function getByTransaksiId(int $transaksiId)
    {
        return $this->where('transaksi_id', $transaksiId)->first();
    }

    /**
     * Ambil semua serah terima dengan detail
     */
    public function getAllWithDetails()
    {
        return $this->select(
            'serah_terima.*,
             transaksi.kode_transaksi, transaksi.status_transaksi, transaksi.metode_pembelian,
             motor.nama_motor, motor.merek, motor.tipe, motor.tahun,
             motor_warna.warna,
             users.nama_lengkap, users.no_telepon'
        )
            ->join('transaksi', 'transaksi.id = serah_terima.transaksi_id', 'left')
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->orderBy('serah_terima.tanggal', 'ASC')
            ->orderBy('serah_terima.waktu', 'ASC')
            ->findAll();
    }

    /**
     * Ambil detail serah terima (untuk gudang & admin)
     */
    public function getDetail(int $transaksiId)
    {
        return $this->select(
            'serah_terima.*,
             transaksi.kode_transaksi, transaksi.status_transaksi, 
             transaksi.tipe_pembayaran, transaksi.total_harga, transaksi.metode_pembelian,
             motor.nama_motor, motor.merek, motor.tipe, motor.tahun,
             motor.gambar as gambar_motor,
             motor_warna.warna,
             users.nama_lengkap, users.nik, users.no_telepon, users.alamat'
        )
            ->join('transaksi', 'transaksi.id = serah_terima.transaksi_id', 'left')
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('serah_terima.transaksi_id', $transaksiId)
            ->first();
    }

    /**
     * Buat atau update jadwal serah terima
     */
    public function setJadwal(int $transaksiId, string $tanggal, string $waktu, string $metode)
    {
        $existing = $this->getByTransaksiId($transaksiId);

        $data = [
            'tanggal'            => $tanggal,
            'waktu'              => $waktu,
            'metode_pengambilan' => $metode,
            'status'             => 'menunggu',
        ];

        if ($existing) {
            return $this->update($existing['id'], $data);
        }

        $data['transaksi_id'] = $transaksiId;
        return $this->insert($data);
    }

    /**
     * Tandai serah terima sebagai selesai
     */
    public function selesaikan(int $transaksiId)
    {
        $existing = $this->getByTransaksiId($transaksiId);
        if ($existing) {
            return $this->update($existing['id'], ['status' => 'selesai']);
        }
        return false;
    }

    /**
     * Hitung serah terima per status
     */
    public function countByStatus(string $status)
    {
        return $this->where('status', $status)->countAllResults();
    }

    /**
     * Ambil jadwal serah terima hari ini
     */
    public function getToday()
    {
        return $this->select(
            'serah_terima.*,
             transaksi.kode_transaksi,
             motor.nama_motor, motor.merek,
             motor_warna.warna,
             users.nama_lengkap, users.no_telepon'
        )
            ->join('transaksi', 'transaksi.id = serah_terima.transaksi_id', 'left')
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('serah_terima.tanggal', date('Y-m-d'))
            ->where('serah_terima.status', 'menunggu')
            ->orderBy('serah_terima.waktu', 'ASC')
            ->findAll();
    }

    /**
     * Update status pengiriman (untuk metode diantar)
     */
    public function updateStatusPengiriman(int $transaksiId, string $statusPengiriman)
    {
        $existing = $this->getByTransaksiId($transaksiId);
        if ($existing) {
            return $this->update($existing['id'], ['status_pengiriman' => $statusPengiriman]);
        }
        return false;
    }

    /**
     * Tandai pesanan sebagai selesai (update status serah terima)
     */
    public function markOrderComplete(int $transaksiId)
    {
        $existing = $this->getByTransaksiId($transaksiId);
        if ($existing) {
            return $this->update($existing['id'], ['status' => 'selesai']);
        }
        return false;
    }

    /**
     * Update bukti terima (untuk customer)
     */
    public function updateBuktiTerima(int $transaksiId, string $buktiPath)
    {
        $existing = $this->getByTransaksiId($transaksiId);
        if ($existing) {
            return $this->update($existing['id'], ['bukti_terima' => $buktiPath]);
        }
        return false;
    }
}
