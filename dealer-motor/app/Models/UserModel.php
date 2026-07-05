<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'nama_lengkap',
        'nama_penerima',
        'nik',
        'no_telepon',
        'email',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'password',
        'level',
        'foto_ktp',
        'aktif',
        'status_akun',
        'gambar_ktp',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;


    /**
     * Event: Hash password otomatis sebelum insert
     */
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Hash password jika belum di-hash
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $password = $data['data']['password'];
            // Cek apakah sudah di-hash (panjang hash bcrypt ~60 karakter)
            if (strlen($password) < 60) {
                $data['data']['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
        }
        return $data;
    }

    /**
     * Cari user berdasarkan email (untuk login)
     */
    public function findByEmail(string $email)
    {
        return $this->where('email', $email)
            ->where('aktif', 1)
            ->first();
    }

    /**
     * Cari user berdasarkan NIK
     */
    public function findByNik(string $nik)
    {
        return $this->where('nik', $nik)->first();
    }

    /**
     * Ambil semua customer (level 3), aktif saja
     */
    public function getCustomers()
    {
        return $this->where('level', 3)
            ->where('aktif', 1)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Ambil semua staff (bukan customer)
     */
    public function getStaff()
    {
        return $this->where('level !=', 3)
            ->orderBy('level', 'ASC')
            ->findAll();
    }

    /**
     * Cari customer berdasarkan NIK atau nama (untuk pencarian admin)
     */
    public function searchCustomer(string $keyword)
    {
        return $this->where('level', 3)
            ->where('aktif', 1)
            ->groupStart()
            ->like('nama_lengkap', $keyword)
            ->orLike('nik', $keyword)
            ->orLike('no_telepon', $keyword)
            ->orLike('email', $keyword)
            ->groupEnd()
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Hitung jumlah user per level
     */
    public function countByLevel(int $level)
    {
        return $this->where('level', $level)
            ->where('aktif', 1)
            ->countAllResults();
    }
}
