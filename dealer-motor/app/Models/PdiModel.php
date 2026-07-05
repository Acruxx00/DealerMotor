<?php

namespace App\Models;

use CodeIgniter\Model;

class PdiModel extends Model
{
    protected $table         = 'pdi';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'transaksi_id',
        'body',
        'rangka',
        'listrik',
        'mesin',
        'catatan',
        'status'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * Ambil data PDI berdasarkan transaksi_id
     */
    public function getByTransaksiId(int $transaksiId)
    {
        return $this->where('transaksi_id', $transaksiId)->first();
    }

    /**
     * Ambil semua PDI dengan detail transaksi dan motor
     */
    public function getAllWithDetails()
    {
        return $this->select(
            'pdi.*,
             transaksi.kode_transaksi, transaksi.status_transaksi,
             motor.nama_motor, motor.merek, motor.tipe, motor.warna, motor.tahun,
             users.nama_lengkap'
        )
            ->join('transaksi', 'transaksi.id = pdi.transaksi_id', 'left')
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->orderBy('pdi.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Ambil PDI berdasarkan status
     */
    public function getByStatus(string $status)
    {
        return $this->select(
            'pdi.*,
             transaksi.kode_transaksi,
             motor.nama_motor, motor.merek, motor.warna,
             users.nama_lengkap'
        )
            ->join('transaksi', 'transaksi.id = pdi.transaksi_id', 'left')
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('pdi.status', $status)
            ->orderBy('pdi.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Ambil detail PDI untuk form pengisian (gudang)
     */
    public function getForForm(int $transaksiId)
    {
        return $this->select(
            'pdi.*,
             transaksi.kode_transaksi, transaksi.status_transaksi,
             motor.nama_motor, motor.merek, motor.tipe, motor.warna, motor.tahun, motor.deskripsi,
             users.nama_lengkap, users.nik'
        )
            ->join('transaksi', 'transaksi.id = pdi.transaksi_id', 'left')
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('pdi.transaksi_id', $transaksiId)
            ->first();
    }

    /**
     * Update hasil PDI
     */
    public function submitPDI(int $transaksiId, array $data)
    {
        $existing = $this->getByTransaksiId($transaksiId);

        if ($existing) {
            return $this->update($existing['id'], $data);
        }

        return $this->insert(array_merge(['transaksi_id' => $transaksiId], $data));
    }

    /**
     * Hitung PDI per status
     */
    public function countByStatus(string $status)
    {
        return $this->where('status', $status)->countAllResults();
    }
}
