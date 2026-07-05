<?php

namespace App\Controllers;

use App\Models\MotorModel;
use App\Models\TransaksiModel;
use App\Models\PembayaranCashModel;
use App\Models\PembayaranLeasingModel;
use App\Models\PdiModel;
use App\Models\SerahTerimaModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    /**
     * Dashboard utama — konten berbeda per level user
     */
    public function index()
    {
        $level = session()->get('level');

        // Data default yang selalu ada
        $data = [
            'title'       => 'Dashboard - MotorHub',
            'level'       => $level,
            'nama'        => session()->get('nama_lengkap'),
            'levelLabel'  => $this->getLevelLabel($level),
        ];

        try {
            switch ($level) {
                case 0:
                    $data = array_merge($data, $this->dataOwner());
                    break;
                case 1:
                    $data = array_merge($data, $this->dataAdmin());
                    break;
                case 2:
                    $data = array_merge($data, $this->dataGudang());
                    break;
                case 3:
                    $data = array_merge($data, $this->dataCustomer());
                    break;
            }
        } catch (\Exception $e) {
            log_message('error', 'Dashboard error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            // Tetap tampilkan dashboard dengan data kosong
            $data['error_message'] = 'Gagal memuat beberapa data. Error: ' . $e->getMessage();
        }

        return view('templates/header', $data)
            . view('dashboard/index', $data)
            . view('templates/footer');
    }

    /**
     * Data untuk Owner (Level 0)
     * Fokus: ringkasan bisnis, pendapatan, jumlah transaksi
     */
    private function dataOwner(): array
    {
        $transaksiModel = new TransaksiModel();

        // Total pendapatan (transaksi selesai)
        $totalPendapatan = $transaksiModel->totalPendapatan();

        // Hitung per status
        $menungguBayar  = $transaksiModel->countByStatus('menunggu_pembayaran');
        $pembayaranValid = $transaksiModel->countByStatus('pembayaran_valid');
        $pdi             = $transaksiModel->countByStatus('pdi');
        $siapSerah       = $transaksiModel->countByStatus('siap_serah_terima');
        $selesai         = $transaksiModel->countByStatus('selesai');
        $dibatalkan      = $transaksiModel->countByStatus('dibatalkan');
        $totalTransaksi  = $transaksiModel->countAllResults();

        // Pendapatan bulan ini
        $pendapatanBulanIni = $transaksiModel->totalPendapatan([
            'tanggal_mulai'  => date('Y-m-01'),
            'tanggal_selesai' => date('Y-m-d'),
        ]);

        // 5 transaksi terakhir
        $recentTransaksi = $transaksiModel->getWithDetails();
        $recentTransaksi = array_slice($recentTransaksi, 0, 5);

        // Distribusi cash vs leasing
        $cashCount = $transaksiModel->where('tipe_pembayaran', 'cash')
            ->where('status_transaksi', 'selesai')
            ->countAllResults();
        $leasingCount = $transaksiModel->where('tipe_pembayaran', 'leasing')
            ->where('status_transaksi', 'selesai')
            ->countAllResults();

        // Distribusi online vs offline
        $onlineCount = $transaksiModel->where('metode_pembelian', 'online')
            ->where('status_transaksi', 'selesai')
            ->countAllResults();
        $offlineCount = $transaksiModel->where('metode_pembelian', 'offline')
            ->where('status_transaksi', 'selesai')
            ->countAllResults();

        return [
            'ownerData' => [
                'total_pendapatan'      => $totalPendapatan,
                'pendapatan_bulan_ini'  => $pendapatanBulanIni,
                'total_transaksi'       => $totalTransaksi,
                'selesai'               => $selesai,
                'menunggu_bayar'        => $menungguBayar,
                'pembayaran_valid'      => $pembayaranValid,
                'pdi_count'             => $pdi,
                'siap_serah'            => $siapSerah,
                'dibatalkan'            => $dibatalkan,
                'cash_count'            => $cashCount,
                'leasing_count'         => $leasingCount,
                'online_count'          => $onlineCount,
                'offline_count'         => $offlineCount,
                'recent_transaksi'      => $recentTransaksi,
            ],
        ];
    }

    /**
     * Data untuk Admin (Level 1)
     * Fokus: stok motor, antrian pembayaran, transaksi offline
     */
    private function dataAdmin(): array
    {
        $motorModel             = new MotorModel();
        $transaksiModel         = new TransaksiModel();
        $pembayaranCashModel    = new PembayaranCashModel();
        $pembayaranLeasingModel = new PembayaranLeasingModel();

        // Statistik motor
        $totalMotor   = $motorModel->countActive();
        $totalStok    = $motorModel->totalStok();
        $stokHabis    = $motorModel->where('status', 1)->where('stok', 0)->countAllResults();

        // Antrian pembayaran cash menunggu (Hanya Online)
        $antrianCash = array_filter($pembayaranCashModel->getMenunggu(), function($item) {
            return $item['metode_pembelian'] === 'online';
        });

        // Antrian leasing menunggu (Hanya Online)
        $antrianLeasing = array_filter($pembayaranLeasingModel->getMenunggu(), function($item) {
            return $item['metode_pembelian'] === 'online';
        });

        // Transaksi menunggu PDI
        $menungguPDI = $transaksiModel->getForPDI();

        // ==========================================
        // PERBAIKAN: Query langsung dengan LEFT JOIN
        // ==========================================
        $db = \Config\Database::connect();
        $siapSerah = $db->table('transaksi')
            ->select('transaksi.*, motor.nama_motor, motor.merek, users.nama_lengkap, users.nik, serah_terima.tanggal, serah_terima.waktu, serah_terima.metode_pengambilan')
            ->join('motor', 'motor.id = transaksi.motor_id', 'left')
            ->join('users', 'users.id = transaksi.user_id', 'left')
            ->join('serah_terima', 'serah_terima.transaksi_id = transaksi.id', 'left')
            ->where('transaksi.status_transaksi', 'siap_serah_terima')
            ->orderBy('transaksi.created_at', 'DESC')
            ->get()->getResultArray();

        // Transaksi hari ini
        $transaksiHariIni = $transaksiModel->countToday();

        return [
            'adminData' => [
                'total_motor'        => $totalMotor,
                'total_stok'         => $totalStok,
                'stok_habis'         => $stokHabis,
                'antrian_cash'       => $antrianCash,
                'antrian_leasing'    => $antrianLeasing,
                'menunggu_pdi'       => $menungguPDI,
                'siap_serah'         => $siapSerah,
                'transaksi_hari_ini' => $transaksiHariIni,
            ],
        ];
    }

    /**
     * Data untuk Gudang (Level 2)
     * Fokus: antrian PDI, jadwal serah terima hari ini
     */
    private function dataGudang(): array
    {
        $transaksiModel  = new TransaksiModel();
        $pdiModel        = new PdiModel();
        $serahTerimaModel = new SerahTerimaModel();

        // Antrian PDI yang harus diisi
        $antrianPDI = $transaksiModel->getForPDI();

        // PDI yang sudah pernah diisi (riwayat)
        $riwayatPDI = $pdiModel->getAllWithDetails();
        $riwayatPDI = array_slice($riwayatPDI, 0, 5);

        // Serah terima hari ini
        $jadwalHariIni = $serahTerimaModel->getToday();

        // Semua serah terima menunggu
        $semuaSerahTerima = $serahTerimaModel->getAllWithDetails();

        // ==========================================
        // PERBAIKAN DI SINI
        // ==========================================
        // Ubah dari mengandalkan tabel PDI, menjadi menghitung array antrianPDI
        $pdiMenunggu = count($antrianPDI);

        // Statistik PDI yang sudah tervalidasi (lulus/gagal) tetap pakai tabel PDI
        $pdiLulus    = $pdiModel->countByStatus('lulus');
        $pdiGagal    = $pdiModel->countByStatus('gagal');
        // ==========================================

        return [
            'gudangData' => [
                'antrian_pdi'        => $antrianPDI,
                'riwayat_pdi'        => $riwayatPDI,
                'jadwal_hari_ini'    => $jadwalHariIni,
                'semua_serah_terima' => $semuaSerahTerima,
                'pdi_menunggu'       => $pdiMenunggu, // Sekarang angkannya akan sama dengan daftar Antrian
                'pdi_lulus'          => $pdiLulus,
                'pdi_gagal'          => $pdiGagal,
            ],
        ];
    }

    /**
     * Data untuk Customer (Level 3)
     * Fokus: transaksi pribadi, status masing-masing
     */
    private function dataCustomer(): array
    {
        $transaksiModel = new TransaksiModel();
        $userId = session()->get('user_id');

        // Ambil semua transaksi customer ini
        $transaksiList = $transaksiModel->getByUser($userId);

        // Hitung per status
        $menungguBayar = 0;
        $pembayaranValid = 0;
        $pdiCount = 0;
        $siapSerah = 0;
        $selesai = 0;

        foreach ($transaksiList as $t) {
            switch ($t['status_transaksi']) {
                case 'menunggu_pembayaran':
                    $menungguBayar++;
                    break;
                case 'pembayaran_valid':
                    $pembayaranValid++;
                    break;
                case 'pdi':
                    $pdiCount++;
                    break;
                case 'siap_serah_terima':
                    $siapSerah++;
                    break;
                case 'selesai':
                    $selesai++;
                    break;
            }
        }

        return [
            'customerData' => [
                'transaksi_list'    => $transaksiList,
                'menunggu_bayar'    => $menungguBayar,
                'pembayaran_valid'  => $pembayaranValid,
                'pdi_count'         => $pdiCount,
                'siap_serah'        => $siapSerah,
                'selesai'           => $selesai,
                'total_transaksi'   => count($transaksiList),
            ],
        ];
    }

    /**
     * Label teks untuk level user
     */
    private function getLevelLabel(int $level): string
    {
        return match ($level) {
            0 => 'Owner',
            1 => 'Admin',
            2 => 'Gudang',
            3 => 'Customer',
            default => 'User',
        };
    }
}
