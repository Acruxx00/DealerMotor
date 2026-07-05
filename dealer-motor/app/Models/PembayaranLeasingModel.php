<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranLeasingModel extends Model
{
    protected $table         = 'pembayaran_leasing';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'transaksi_id',
        'nama_leasing',
        'tenor',
        'dp',
        'cicilan_per_bulan',
        'biaya_tambahan_per_bulan',
        'total_biaya_leasing',
        'denda_telat',
        'bukti_transfer',
        'status_leasing',
        'metode'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * Ambil data pembayaran leasing berdasarkan transaksi_id
     */
    public function getByTransaksiId(int $transaksiId)
    {
        return $this->where('transaksi_id', $transaksiId)->first();
    }

    /**
     * Ambil semua pembayaran leasing yang menunggu persetujuan
     */
    public function getMenunggu()
    {
        return $this->select(
            'pembayaran_leasing.*,
             transaksi.kode_transaksi, transaksi.total_harga, transaksi.metode_pembelian,
             motor.nama_motor, motor.merek,
             users.nama_lengkap, users.email'
        )
            ->join('transaksi', 'transaksi.id = pembayaran_leasing.transaksi_id', 'left')
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('pembayaran_leasing.status_leasing', 'menunggu')
            ->orderBy('pembayaran_leasing.created_at', 'ASC')
            ->findAll();
    }

    /**
     * Setujui pembayaran leasing
     */
    public function setujui(int $transaksiId)
    {
        return $this->where('transaksi_id', $transaksiId)
            ->set('status_leasing', 'disetujui')
            ->update();
    }

    /**
     * Tolak pembayaran leasing
     */
    public function tolak(int $transaksiId)
    {
        return $this->where('transaksi_id', $transaksiId)
            ->set('status_leasing', 'ditolak')
            ->update();
    }

    /**
     * Buat pembayaran leasing baru untuk transaksi offline
     */
    public function createOffline(int $transaksiId, array $data)
    {
        return $this->insert([
            'transaksi_id'     => $transaksiId,
            'nama_leasing'     => $data['nama_leasing'],
            'tenor'            => $data['tenor'],
            'dp'               => $data['dp'],
            'cicilan_per_bulan' => $data['cicilan_per_bulan'],
            'status_leasing'   => 'menunggu',
            'metode'           => 'offline',
            'bukti_transfer'   => null
        ]);
    }
}
