<?php
// Definisikan variabel default agar tidak error undefined
$transaksi = $transaksi ?? [];
?>

<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            color: #EF4444; /* Red color for rejection */
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #EF4444; /* Red color for rejection */
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">Pemberitahuan Pembayaran - Ditolak ❌</div>

        <p>Halo <strong><?= esc($transaksi['nama_lengkap'] ?? 'Customer') ?></strong>,</p>

        <p>Kami ingin memberitahukan bahwa pembayaran untuk transaksi motor <strong><?= esc($transaksi['nama_motor'] ?? 'Anda') ?> (<?= esc($transaksi['warna'] ?? '-') ?>)</strong> dengan kode transaksi <strong><?= esc($transaksi['kode_transaksi'] ?? '-') ?></strong> telah **ditolak** oleh admin kami.</p>

        <p>Mohon maaf atas ketidaknyamanannya. Pembayaran Anda ditolak karena beberapa alasan, kemungkinan karena bukti transfer tidak valid atau tidak sesuai. Silakan periksa kembali bukti transfer Anda.</p>

        <p>Anda dapat mengunggah ulang bukti pembayaran yang benar melalui halaman detail transaksi Anda:</p>

        <a href="<?= base_url('/customer/transaksi/' . ($transaksi['id'] ?? '')) ?>" class="button">Unggah Ulang Bukti Pembayaran</a>

        <p style="margin-top: 30px; font-size: 12px; color: #888;">Jika tombol tidak berfungsi, salin tautan ini: <?= base_url('/customer/transaksi/' . ($transaksi['id'] ?? '')) ?></p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 12px; color: #888;">Terima kasih telah berbelanja di MotorHub Dealer.</p>
    </div>
</body>

</html>
