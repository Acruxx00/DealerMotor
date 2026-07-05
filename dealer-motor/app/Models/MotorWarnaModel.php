<?php

namespace App\Models;

use CodeIgniter\Model;

class MotorWarnaModel extends Model
{
    protected $table         = 'motor_warna';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $allowedFields = ['motor_id', 'warna', 'stok'];
    protected $useTimestamps = true;

    /**
     * Ambil semua warna berdasarkan ID Motor
     */
    public function getByMotorId(int $motorId)
    {
        return $this->where('motor_id', $motorId)->findAll();
    }

    /**
     * Kurangi stok warna tertentu saat transaksi
     */
    public function kurangiStok(int $warnaId, int $jumlah = 1)
    {
        $warna = $this->find($warnaId);
        if ($warna && $warna['stok'] >= $jumlah) {
            return $this->update($warnaId, ['stok' => $warna['stok'] - $jumlah]);
        }
        return false;
    }

    /**
     * Konversi nama warna menjadi kode hex dan tentukan warna teks
     */
    public static function getWarnaHexColor(string $warna): array
    {
        $warnaMap = [
            'hitam' => ['hex' => '#1a1a1a', 'text' => '#ffffff'],
            'putih' => ['hex' => '#ffffff', 'text' => '#1a1a1a'],
            'merah' => ['hex' => '#ef4444', 'text' => '#ffffff'],
            'biru' => ['hex' => '#3b82f6', 'text' => '#ffffff'],
            'hijau' => ['hex' => '#10b981', 'text' => '#ffffff'],
            'kuning' => ['hex' => '#fbbf24', 'text' => '#1a1a1a'],
            'orange' => ['hex' => '#f97316', 'text' => '#ffffff'],
            'ungu' => ['hex' => '#a855f7', 'text' => '#ffffff'],
            'abu' => ['hex' => '#6b7280', 'text' => '#ffffff'],
            'coklat' => ['hex' => '#92400e', 'text' => '#ffffff'],
            'pink' => ['hex' => '#ec4899', 'text' => '#ffffff'],
            'cyan' => ['hex' => '#06b6d4', 'text' => '#ffffff'],
            'lime' => ['hex' => '#84cc16', 'text' => '#000000'],
            'indigo' => ['hex' => '#4f46e5', 'text' => '#ffffff'],
            'teal' => ['hex' => '#14b8a6', 'text' => '#ffffff'],
            'rose' => ['hex' => '#f43f5e', 'text' => '#ffffff'],
            'silver' => ['hex' => '#c0c0c0', 'text' => '#1a1a1a'],
            'gold' => ['hex' => '#ffd700', 'text' => '#1a1a1a'],
            'maroon' => ['hex' => '#800000', 'text' => '#ffffff'],
            'navy' => ['hex' => '#000080', 'text' => '#ffffff'],
            'doff' => ['hex' => '#4a5568', 'text' => '#ffffff'],
            'metalik' => ['hex' => '#c0c0c0', 'text' => '#1a1a1a'],
            'racing' => ['hex' => '#dc2626', 'text' => '#ffffff'],
            'pearl' => ['hex' => '#f3f4f6', 'text' => '#1a1a1a'],
            'matte' => ['hex' => '#6b7280', 'text' => '#ffffff'],
            'glossy' => ['hex' => '#1f2937', 'text' => '#ffffff'],
        ];

        $warnaLower = strtolower(trim($warna));
        
        // Cek kecocokan langsung
        foreach ($warnaMap as $key => $color) {
            if (strpos($warnaLower, $key) !== false) {
                return $color;
            }
        }

        // Default jika tidak ditemukan
        return ['hex' => '#e5e7eb', 'text' => '#1f2937'];
    }
}
