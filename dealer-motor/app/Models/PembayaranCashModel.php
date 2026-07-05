<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranCashModel extends Model
{
    protected $table         = 'pembayaran_cash';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'transaksi_id',
        'bukti_transfer',
        'status',
        'metode'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * Ambil data pembayaran cash berdasarkan transaksi_id
     */
    public function getByTransaksiId(int $transaksiId)
    {
        return $this->where('transaksi_id', $transaksiId)->first();
    }

    /**
     * Ambil semua pembayaran cash yang menunggu validasi
     * Dengan join ke transaksi dan user
     */
    public function getMenunggu()
    {
        return $this->select(
            'pembayaran_cash.*,
             transaksi.kode_transaksi, transaksi.total_harga, transaksi.metode_pembelian,
             motor.nama_motor, motor.merek,
             users.nama_lengkap, users.email'
        )
            ->join('transaksi', 'transaksi.id = pembayaran_cash.transaksi_id', 'left')
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('pembayaran_cash.status', 'menunggu')
            ->orderBy('pembayaran_cash.created_at', 'ASC')
            ->findAll();
    }

    /**
     * Validasi pembayaran cash (ubah status)
     */
    public function validasi(int $transaksiId, string $status)
    {
        return $this->where('transaksi_id', $transaksiId)
            ->set('status', $status)
            ->update();
    }

    /**
     * Buat pembayaran cash baru untuk transaksi offline
     */
    public function createOffline(int $transaksiId)
    {
        return $this->insert([
            'transaksi_id'  => $transaksiId,
            'status'        => 'disetujui',
            'metode'        => 'offline',
            'bukti_transfer' => null
        ]);
    }
}
