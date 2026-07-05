<?php

namespace App\Models;

use CodeIgniter\Model;

class MotorModel extends Model
{
    protected $table         = 'motor';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'nama_motor',
        'merek',
        'tipe',
        'tahun',
        'warna', // Dibuat default '-' di controller, tidak dipakai untuk stok lagi
        'harga',
        'stok',  // Akan diupdate otomatis oleh recalculateStok()
        'gambar',
        'deskripsi',
        'status'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil semua motor aktif yang punya stok > 0
     */
    public function getAvailable()
    {
        $db = \Config\Database::connect();

        // Cari motor_id yang total stoknya di motor_warna lebih dari 0
        $motorIdsWithStock = $db->table('motor_warna')
            ->select('motor_id')
            ->where('stok >', 0)
            ->groupBy('motor_id')
            ->get()->getResultArray();

        $ids = array_column($motorIdsWithStock, 'motor_id');

        if (empty($ids)) {
            return [];
        }

        return $this->whereIn('id', $ids)
            ->where('status', 1)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function getActive()
    {
        return $this->where('status', 1)
            ->orderBy('merek', 'ASC')
            ->orderBy('nama_motor', 'ASC')
            ->findAll();
    }

    public function getAll()
    {
        return $this->orderBy('merek', 'ASC')
            ->orderBy('nama_motor', 'ASC')
            ->findAll();
    }

    public function search(string $keyword)
    {
        return $this->where('status', 1)
            ->groupStart()
            ->like('nama_motor', $keyword)
            ->orLike('merek', $keyword)
            ->orLike('tipe', $keyword)
            ->groupEnd()
            ->orderBy('merek', 'ASC')
            ->findAll();
    }

    public function getByMerek(string $merek)
    {
        return $this->where('status', 1)
            ->where('merek', $merek)
            ->orderBy('nama_motor', 'ASC')
            ->findAll();
    }

    public function getMerekList()
    {
        $result = $this->select('merek')
            ->where('status', 1)
            ->distinct()
            ->orderBy('merek', 'ASC')
            ->findAll();

        return array_column($result, 'merek');
    }

    public function getTipeList()
    {
        $result = $this->select('tipe')
            ->where('status', 1)
            ->distinct()
            ->orderBy('tipe', 'ASC')
            ->findAll();

        return array_column($result, 'tipe');
    }

    /**
     * Hitung total stok keseluruhan (dari tabel varian warna)
     */
    public function totalStok()
    {
        $db = \Config\Database::connect();
        $result = $db->table('motor_warna')
            ->selectSum('stok')
            ->get()
            ->getRow();

        return (int) ($result->stok ?? 0);
    }

    /**
     * BARU: Hitung ulang total stok motor berdasarkan varian warnanya
     * dan update ke tabel motor utama. 
     */
    public function recalculateStok(int $motorId)
    {
        $db = \Config\Database::connect();
        $result = $db->table('motor_warna')
            ->selectSum('stok')
            ->where('motor_id', $motorId)
            ->get()
            ->getRow();

        $totalStok = (int) ($result->stok ?? 0);
        $status = ($totalStok > 0) ? 1 : 0;

        return $this->update($motorId, [
            'stok'   => $totalStok,
            'status' => $status
        ]);
    }

    public function kurangiStok(int $motorId, int $jumlah = 1)
    {
        $res = $this->db->table($this->table)
            ->where('id', $motorId)
            ->where('stok >=', $jumlah)
            ->set('stok', 'stok - ' . (int) $jumlah, false)
            ->update();

        if ($res) {
            $motor = $this->find($motorId);
            if ($motor && $motor['stok'] <= 0) {
                $this->update($motorId, ['status' => 0]);
            }
        }

        return $res;
    }

    public function tambahStok(int $motorId, int $jumlah = 1)
    {
        $res = $this->db->table($this->table)
            ->where('id', $motorId)
            ->set('stok', 'stok + ' . (int) $jumlah, false)
            ->update();

        if ($res) {
            $motor = $this->find($motorId);
            if ($motor && $motor['stok'] > 0) {
                $this->update($motorId, ['status' => 1]);
            }
        }

        return $res;
    }

    public function countActive()
    {
        return $this->where('status', 1)->countAllResults();
    }
}
