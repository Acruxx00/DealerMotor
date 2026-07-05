<?php
// app/Libraries/NotificationService.php

namespace App\Libraries;

class NotificationService
{
    /**
     * Kirim Notifikasi PDI Selesai (Hanya Email)
     */
    public function sendPdiNotification(array $transaksi)
    {
        $this->sendEmailPdi($transaksi);
    }

    /**
     * Kirim Email
     */
    private function sendEmailPdi(array $transaksi)
    {
        $email = \Config\Services::email();

        $email->setTo($transaksi['email']);

        $subject = "Update Transaksi - Motor Anda Siap Diambil!";

        // Kirim hanya variabel $transaksi ke view
        $message = view('emails/pdi_selesai', [
            'transaksi' => $transaksi
        ]);

        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()) {
            log_message('info', 'Email PDI notifikasi terkirim ke: ' . $transaksi['email']);
        } else {
            log_message('error', 'Gagal kirim email PDI: ' . $email->printDebugger(['headers']));
        }
    }

    /**
     * Kirim notifikasi Akun Disetujui
     */
    public function sendAccountApprovedNotification(array $user)
    {
        $this->sendEmailAkunAktif($user);
    }

    private function sendEmailAkunAktif(array $user)
    {
        $email = \Config\Services::email();
        $email->setTo($user["email"]);

        $subject = "Akun MotorHub Anda Telah Aktif!";
        $message = view("emails/akun_disetujui", ["user" => $user]); // Buat view ini di langkah 6

        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()) {
            log_message("info", "Email notifikasi akun aktif terkirim ke: " . $user["email"]);
        } else {
            log_message("error", "Gagal kirim email akun aktif: " . $email->printDebugger(["headers"]));
        }
    }

    /**
     * Kirim Notifikasi Pembayaran Ditolak (Email)
     */
    public function sendPaymentRejectedNotification(array $transaksi)
    {
        $this->sendEmailPaymentRejected($transaksi);
    }

    private function sendEmailPaymentRejected(array $transaksi)
    {
        $email = \Config\Services::email();

        // Pastikan email customer tersedia
        if (empty($transaksi["email"])) {
            log_message("error", "Gagal kirim email pembayaran ditolak: Email customer tidak ditemukan untuk transaksi ID " . $transaksi["id"]);
            return;
        }

        $email->setTo($transaksi["email"]);
        $email->setFrom("kimimaki05@gmail.com", "MotorHub Dealer"); // Samakan dengan email di .env
        $email->setReplyTo("support@motorhub.com", "Support MotorHub");

        $subject = "Pemberitahuan Pembayaran Ditolak - Transaksi " . $transaksi["kode_transaksi"];

        $message = view("emails/pembayaran_ditolak", [
            "transaksi" => $transaksi
        ]);

        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()) {
            log_message("info", "Email pembayaran ditolak terkirim ke: " . $transaksi["email"]);
        } else {
            log_message("error", "Gagal kirim email pembayaran ditolak: " . $email->printDebugger(["headers"]));
        }
    }

    /**
     * Kirim notifikasi Akun Ditolak
     */
    public function sendAccountRejectedNotification(array $user)
    {
        $this->sendEmailAkunDitolak($user);
    }

    private function sendEmailAkunDitolak(array $user)
    {
        $email = \Config\Services::email();
        $email->setTo($user["email"]);

        $subject = "Pendaftaran Akun MotorHub Anda Ditolak";
        $message = view("emails/akun_ditolak", ["nama_lengkap" => $user["nama_lengkap"]]);

        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()) {
            log_message("info", "Email notifikasi akun ditolak terkirim ke: " . $user["email"]);
        } else {
            log_message("error", "Gagal kirim email akun ditolak: " . $email->printDebugger(["headers"]));
        }
    }
}
