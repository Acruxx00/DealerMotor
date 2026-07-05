<?php

namespace App\Validation;

use CodeIgniter\Validation\Rules;

class CustomRules extends Rules
{
    /**
     * Validasi nama lengkap:
     * - Hanya huruf (a-z, A-Z) dan spasi
     * - Tidak boleh mengandung angka atau simbol khusus
     */
    public function nama_lengkap(string $str): bool
    {
        // Hanya huruf dan spasi, minimal 3 karakter
        return (bool) preg_match('/^[a-zA-Z\s]{3,}$/', $str);
    }

    /**
     * Validasi NIK:
     * - Hanya angka
     * - Tepat 16 digit (tidak kurang, tidak lebih)
     */
    public function nik_valid(string $str): bool
    {
        return (bool) preg_match('/^[0-9]{16}$/', $str);
    }

    /**
     * Validasi nomor telepon:
     * - Hanya angka
     * - Minimal 12 digit, maksimal 14 digit
     */
    public function telepon_valid(string $str): bool
    {
        $length = strlen($str);
        if (!preg_match('/^[0-9]+$/', $str)) {
            return false;
        }
        return ($length >= 12 && $length <= 14);
    }

    /**
     * Validasi alamat:
     * - Huruf, angka, spasi, dan tanda baca umum
     * - Maksimal 100 karakter
     */
    public function alamat_valid(string $str): bool
    {
        if (strlen($str) > 100 || strlen($str) < 5) {
            return false;
        }
        // Izinkan huruf, angka, spasi, titik, koma, strip, garis miring
        return (bool) preg_match('/^[a-zA-Z0-9\s\.\,\-\/]+$/', $str);
    }

    /**
     * Pesan error kustom untuk setiap rule
     */
    public array $nama_lengkap = [
        'label' => 'Nama Lengkap',
        'error' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
    ];

    public array $nik_valid = [
        'label' => 'NIK',
        'error' => 'NIK harus terdiri dari tepat 16 digit angka.',
    ];

    public array $telepon_valid = [
        'label' => 'Nomor Telepon',
        'error' => 'Nomor telepon harus berisi 12-14 digit angka.',
    ];

    public array $alamat_valid = [
        'label' => 'Alamat',
        'error' => 'Alamat hanya boleh berisi huruf, angka, spasi, titik, koma, dan strip. Maksimal 100 karakter.',
    ];
}
