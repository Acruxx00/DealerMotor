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
            color: #4F46E5;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #4F46E5;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">Yay, Motor Anda Siap! 🏍️</div>

        <p>Halo <strong><?= esc($transaksi['nama_lengkap'] ?? 'Customer') ?></strong>,</p>

        <p>Kami ingin memberitahukan bahwa motor <strong><?= esc($transaksi['nama_motor'] ?? 'Anda') ?> (<?= esc($transaksi['warna'] ?? '-') ?>)</strong> Anda telah berhasil melewati proses pengecekan <strong>Pre-Delivery Inspection (PDI)</strong>.</p>

        <p>Status transaksi Anda sekarang adalah <strong style="color: #41f530;">Siap Serah Terima</strong>.</p>

        <p>Silakan klik tombol di bawah ini untuk masuk ke akun Anda dan memilih jadwal pengambilan motor:</p>

        <a href="<?= base_url('/login') ?>" class="button">Pilih Jadwal Serah Terima</a>

        <p style="margin-top: 30px; font-size: 12px; color: #888;">Jika tombol tidak berfungsi, salin tautan ini: <?= base_url('/login') ?></p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 12px; color: #888;">Terima kasih telah berbelanja di MotorHub Dealer.</p>
    </div>
</body>

</html>