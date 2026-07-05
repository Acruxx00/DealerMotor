<?php
// Definisikan variabel default agar tidak error undefined
$user = $user ?? [];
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
        <div class="header">Akun Anda Telah Aktif! 🎉</div>
        <p>Halo <strong><?= esc($user['nama_lengkap'] ?? 'Customer') ?></strong>,</p>
        <p>Selamat! Data registrasi Anda telah diverifikasi oleh tim Admin MotorHub. Akun Anda sekarang sudah aktif dan Anda dapat mulai membeli motor impian Anda.</p>

        <p>Silakan klik tombol di bawah ini untuk langsung masuk ke akun Anda:</p>

        <a href="<?= base_url('/login') ?>" class="button">Masuk ke Akun</a>

        <p style="margin-top: 30px; font-size: 12px; color: #888;">Jika tombol tidak berfungsi, salin tautan ini: <?= base_url('/login') ?></p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 12px; color: #888;">Terima kasih telah mempercayakan pembelian motor Anda kepada MotorHub Dealer.</p>
    </div>
</body>

</html>