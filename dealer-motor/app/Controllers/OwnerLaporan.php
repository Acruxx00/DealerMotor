<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class OwnerLaporan extends BaseController
{
    /**
     * Menampilkan halaman filter laporan dan data
     */
    public function index()
    {
        $transaksiModel = new TransaksiModel();

        // 1. Ambil parameter filter dari URL (GET)
        $filters = [
            'tanggal_mulai'    => $this->request->getGet('tanggal_mulai') ?? date('Y-m-01'),
            'tanggal_selesai'  => $this->request->getGet('tanggal_selesai') ?? date('Y-m-d'),
            'status'           => $this->request->getGet('status'),
            'tipe_pembayaran'  => $this->request->getGet('tipe_pembayaran'),
            'metode_pembelian' => $this->request->getGet('metode_pembelian'),
        ];

        // Hapus filter yang kosong agar tidak mengganggu query
        $activeFilters = array_filter($filters, fn($value) => $value !== '' && $value !== null);

        // 2. Ambil data transaksi dari Model berdasarkan filter
        $dataLaporan = $transaksiModel->getLaporan($activeFilters);

        // 3. Hitung Statistik Ringkas
        $totalTransaksi = count($dataLaporan);
        $totalPendapatan = 0;
        $selesaiCount = 0;
        $cashCount = 0;
        $leasingCount = 0;
        $onlineCount = 0;
        $offlineCount = 0;

        foreach ($dataLaporan as $row) {
            if ($row['status_transaksi'] === 'selesai') {
                $totalPendapatan += (float) $row['total_harga'];
                $selesaiCount++;
            }
            if ($row['tipe_pembayaran'] === 'cash') $cashCount++;
            if ($row['tipe_pembayaran'] === 'leasing') $leasingCount++;
            if ($row['metode_pembelian'] === 'online') $onlineCount++;
            if ($row['metode_pembelian'] === 'offline') $offlineCount++;
        }

        // 4. Definisikan Opsi Status untuk Dropdown di View
        $statusOptions = [
            ''                    => 'Semua',
            'menunggu_pembayaran' => 'Menunggu Bayar',
            'pembayaran_valid'    => 'Pembayaran Valid',
            'pdi'                 => 'PDI',
            'siap_serah_terima'   => 'Siap Serah Terima',
            'selesai'             => 'Selesai',
            'dibatalkan'          => 'Dibatalkan',
        ];

        // 5. Kirim semua data yang dibutuhkan View
        $data = [
            'title'        => 'Laporan Transaksi - MotorHub',
            'filters'      => $filters,
            'statusOptions' => $statusOptions,
            'data'         => [
                'totalTransaksi'   => $totalTransaksi,
                'totalPendapatan' => $totalPendapatan,
                'selesaiCount'    => $selesaiCount,
                'cashCount'       => $cashCount,
                'leasingCount'    => $leasingCount,
                'onlineCount'     => $onlineCount,
                'offlineCount'    => $offlineCount,
                'data'            => $dataLaporan, // Ini adalah list transaksi di tabel
            ]
        ];

        return view('templates/header', $data)
            . view('owner/laporan/index', $data)
            . view('templates/footer');
    }

    /**
     * Export laporan ke Excel
     */
    public function excel()
    {
        $transaksiModel = new TransaksiModel();

        $filters = [
            'tanggal_mulai'    => $this->request->getGet('tanggal_mulai') ?? date('Y-m-01'),
            'tanggal_selesai'  => $this->request->getGet('tanggal_selesai') ?? date('Y-m-d'),
            'status'           => $this->request->getGet('status'),
            'tipe_pembayaran'  => $this->request->getGet('tipe_pembayaran'),
            'metode_pembelian' => $this->request->getGet('metode_pembelian'),
        ];

        // Hapus filter yang kosong
        $activeFilters = array_filter($filters, fn($value) => $value !== '' && $value !== null);

        $data = $transaksiModel->getLaporan($activeFilters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Transaksi');

        /*
        |--------------------------------------------------------------------------
        | JUDUL
        |--------------------------------------------------------------------------
        */

        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI MOTORHUB');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', 'Periode: ' . $filters['tanggal_mulai'] . ' s/d ' . $filters['tanggal_selesai']);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', 'Diekspor: ' . date('d M Y H:i:s'));

        /*
        |--------------------------------------------------------------------------
        | HEADER KOLOM (Baris 5)
        |--------------------------------------------------------------------------
        */

        $headers = [
            'No',
            'Kode Transaksi',
            'Tanggal',
            'Customer',
            'NIK',
            'Telepon',
            'Motor',
            'Pembayaran',
            'Total Harga',
            'Status Transaksi',
            'Metode Pembelian',
            'Metode Serah Terima',
            'Status Serah Terima',
            'Status Pengiriman'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $cell = $col . '5';
            $sheet->setCellValue($cell, $header);

            $style = $sheet->getStyle($cell);
            $style->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('991B1B');
            $style->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);
            $style->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            $col++;
        }

        $sheet->getRowDimension(5)->setRowHeight(25);

        /*
        |--------------------------------------------------------------------------
        | DATA TRANSAKSI
        |--------------------------------------------------------------------------
        */

        $row = 6;
        $no  = 1;
        $grandTotal = 0;

        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $item['kode_transaksi']);
            $sheet->setCellValue('C' . $row, date('d M Y H:i', strtotime($item['created_at'])));
            $sheet->setCellValue('D' . $row, $item['nama_lengkap']);
            $sheet->setCellValue('E' . $row, $item['nik']);
            $sheet->setCellValue('F' . $row, $item['no_telepon']);
            $sheet->setCellValue('G' . $row, $item['nama_motor']);
            $sheet->setCellValue('H' . $row, $item['tipe_pembayaran'] === 'cash' ? 'Cash' : 'Leasing');
            $sheet->setCellValue('I' . $row, (float) $item['total_harga']);
            $sheet->getStyle('I' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->setCellValue('J' . $row, $this->statusLabel($item['status_transaksi']));
            $sheet->setCellValue('K' . $row, $item['metode_pembelian'] === 'online' ? 'Online' : 'Offline');
            
            // DATA SERAH TERIMA
            $sheet->setCellValue('L' . $row, !empty($item['metode_pengambilan']) ? ($item['metode_pengambilan'] === 'diantar' ? 'Diantar' : 'Ambil di Showroom') : '-');
            $sheet->setCellValue('M' . $row, !empty($item['status_serah_terima']) ? ($item['status_serah_terima'] === 'selesai' ? 'Selesai' : 'Menunggu') : '-');
            $sheet->setCellValue('N' . $row, !empty($item['status_pengiriman']) ? ucwords(str_replace('_', ' ', $item['status_pengiriman'])) : '-');

            // Border setiap sel data (A sampai N)
            foreach (range('A', 'N') as $c) {
                $sheet->getStyle($c . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            }

            // Warna baris genap (zebra stripe)
            if ($no % 2 === 0) {
                foreach (range('A', 'N') as $c) {
                    $sheet->getStyle($c . $row)
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('F9FAFB');
                }
            }

            $grandTotal += (float) $item['total_harga'];
            $row++;
            $no++;
        }

        /*
        |--------------------------------------------------------------------------
        | BARIS TOTAL
        |--------------------------------------------------------------------------
        */

        $sheet->mergeCells('A' . $row . ':H' . $row);
        $sheet->setCellValue('A' . $row, 'TOTAL TRANSAKSI : ' . ($no - 1));
        $sheet->setCellValue('I' . $row, $grandTotal);
        $sheet->getStyle('I' . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        foreach (range('A', 'N') as $c) {
            $style = $sheet->getStyle($c . $row);
            $style->getFont()->setBold(true);
            $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FEF3C7');
            $style->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }

        /*
        |--------------------------------------------------------------------------
        | LEBAR KOLOM
        |--------------------------------------------------------------------------
        */

        $widths = [
            'A' => 5,
            'B' => 22,
            'C' => 20,
            'D' => 25,
            'E' => 18,
            'F' => 18,
            'G' => 25,
            'H' => 15,
            'I' => 18,
            'J' => 20,
            'K' => 15,
            'L' => 20,
            'M' => 18,
            'N' => 20,
        ];
        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD
        |--------------------------------------------------------------------------
        */

        $filename = 'Laporan_MotorHub_' . $filters['tanggal_mulai'] . '_sd_' . $filters['tanggal_selesai'] . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Label status untuk Excel
     */
    private function statusLabel(string $status): string
    {
        $map = [
            'menunggu_pembayaran' => 'Menunggu Bayar',
            'pembayaran_valid'    => 'Pembayaran Valid',
            'pdi'                 => 'PDI',
            'siap_serah_terima'   => 'Siap Serah Terima',
            'selesai'             => 'Selesai',
            'dibatalkan'          => 'Dibatalkan',
        ];
        return $map[$status] ?? $status;
    }
}
