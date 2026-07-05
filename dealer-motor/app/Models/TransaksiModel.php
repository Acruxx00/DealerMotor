<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table         = 'transaksi';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'kode_transaksi',
        'user_id',
        'motor_id',
        'warna_id',
        'tipe_pembayaran',
        'total_harga',
        'status_transaksi',
        'metode_pembelian',
        'metode_bayar',
        'tanggal_serah_terima',
        'ongkir',
        'bukti_bayar_ongkir',
        'status_bukti_ongkir'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function generateKode()
    {
        $date  = date('Ymd');
        $prefix = 'TRX-' . $date . '-';

        $last = $this->like('kode_transaksi', $prefix)
            ->orderBy('kode_transaksi', 'DESC')
            ->first();

        if ($last) {
            $lastNum = (int) substr($last['kode_transaksi'], -4);
            $newNum  = $lastNum + 1;
        } else {
            $newNum = 1;
        }

        return $prefix . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }

    public function getWithDetails()
    {
        return $this->select(
            'transaksi.*, 
             motor.nama_motor, motor.merek, motor.tipe, motor_warna.warna, motor.gambar as gambar_motor,
             users.nama_lengkap, users.nik, users.no_telepon, users.email'
        )
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->orderBy('transaksi.created_at', 'DESC')
            ->findAll();
    }

    public function getDetail(int $id)
    {
        return $this->select(
            'transaksi.*, 
             motor.nama_motor, motor.merek, motor.tipe, motor.tahun, 
             motor_warna.warna, motor.gambar as gambar_motor, motor.deskripsi,
             users.nama_lengkap, users.nik, users.no_telepon, users.email, 
             users.alamat, users.kelurahan, users.kecamatan, users.kabupaten, users.provinsi, users.kode_pos'
        )
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('transaksi.id', $id)
            ->first();
    }

    public function getByUser(int $userId)
    {
        return $this->select(
            'transaksi.*, 
             motor.nama_motor, motor.merek, motor.tipe, motor_warna.warna, motor.gambar as gambar_motor,
             users.alamat, users.kelurahan, users.kecamatan, users.kabupaten, users.provinsi, users.kode_pos'
        )
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('transaksi.user_id', $userId)
            ->orderBy('transaksi.created_at', 'DESC')
            ->findAll();
    }

    public function getByStatus(string $status)
    {
        return $this->select(
            'transaksi.*, 
             motor.nama_motor, motor.merek, motor.tipe, motor_warna.warna,
             users.nama_lengkap, users.email'
        )
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('transaksi.status_transaksi', $status)
            ->orderBy('transaksi.created_at', 'DESC')
            ->findAll();
    }

    public function getForPDI()
    {
        return $this->select(
            'transaksi.*, 
             motor.nama_motor, motor.merek, motor.tipe, motor_warna.warna, motor.tahun,
             users.nama_lengkap, users.nik'
        )
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('transaksi.status_transaksi', 'pembayaran_valid')
            ->orderBy('transaksi.created_at', 'ASC')
            ->findAll();
    }

    public function getForSerahTerima()
    {
        return $this->select(
            'transaksi.*, 
             motor.nama_motor, motor.merek, motor.tipe, motor_warna.warna, motor.tahun,
             users.nama_lengkap, users.nik, users.no_telepon'
        )
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->where('transaksi.status_transaksi', 'siap_serah_terima')
            ->orderBy('transaksi.tanggal_serah_terima', 'ASC')
            ->findAll();
    }

    public function getLaporan(array $filters = [])
    {
        $builder = $this->select(
            'transaksi.*, 
             motor.nama_motor, motor.merek, motor.tipe, motor_warna.warna,
             users.nama_lengkap, users.nik, users.no_telepon,
             serah_terima.metode_pengambilan, serah_terima.status as status_serah_terima, serah_terima.status_pengiriman,
             serah_terima.tanggal as tgl_serah_terima, serah_terima.waktu as waktu_serah_terima'
        )
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('motor_warna', 'motor_warna.id = transaksi.warna_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->join('serah_terima', 'serah_terima.transaksi_id = transaksi.id', 'left');

        if (!empty($filters['tanggal_mulai'])) {
            $builder->where('transaksi.created_at >=', $filters['tanggal_mulai'] . ' 00:00:00');
        }
        if (!empty($filters['tanggal_selesai'])) {
            $builder->where('transaksi.created_at <=', $filters['tanggal_selesai'] . ' 23:59:59');
        }
        if (!empty($filters['status'])) {
            $builder->where('transaksi.status_transaksi', $filters['status']);
        }
        if (!empty($filters['tipe_pembayaran'])) {
            $builder->where('transaksi.tipe_pembayaran', $filters['tipe_pembayaran']);
        }
        if (!empty($filters['metode_pembelian'])) {
            $builder->where('transaksi.metode_pembelian', $filters['metode_pembelian']);
        }

        return $builder->orderBy('transaksi.created_at', 'DESC')->findAll();
    }

    public function updateStatus(int $id, string $status)
    {
        return $this->update($id, ['status_transaksi' => $status]);
    }

    public function countByStatus(string $status)
    {
        return $this->where('status_transaksi', $status)->countAllResults();
    }

    public function totalPendapatan(array $filters = [])
    {
        $builder = $this->selectSum('total_harga')
            ->where('status_transaksi', 'selesai');

        if (!empty($filters['tanggal_mulai'])) {
            $builder->where('created_at >=', $filters['tanggal_mulai'] . ' 00:00:00');
        }
        if (!empty($filters['tanggal_selesai'])) {
            $builder->where('created_at <=', $filters['tanggal_selesai'] . ' 23:59:59');
        }

        $result = $builder->get()->getRow();
        return (float) ($result->total_harga ?? 0);
    }

    public function countThisMonth()
    {
        return $this->where('MONTH(created_at)', date('m'))
            ->where('YEAR(created_at)', date('Y'))
            ->countAllResults();
    }

    public function countToday()
    {
        return $this->where('DATE(created_at)', date('Y-m-d'))
            ->countAllResults();
    }
}
