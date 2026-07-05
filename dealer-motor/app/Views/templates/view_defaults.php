<?php
// Template defaults — include ini di awal setiap view yang pakai data dari controller
// Ini mencegah "undefined variable" di IDE
$title          = $title ?? 'MotorHub';
$motors         = $motors ?? [];
$featuredMotors = $featuredMotors ?? [];
$motor          = $motor ?? null;
$relatedMotors  = $relatedMotors ?? [];
$merekList      = $merekList ?? [];
$tipeList       = $tipeList ?? [];
$filters        = $filters ?? [];
$stats          = $stats ?? ['total_motor' => 0, 'total_stok' => 0, 'transaksi_bulan' => 0, 'merek_list' => []];
$isCustomer     = $isCustomer ?? false;
$transaksi      = $transaksi ?? null;
$pembayaran     = $pembayaran ?? null;
$leasing        = $leasing ?? null;
$pdi            = $pdi ?? null;
$serahTerima    = $serahTerima ?? null;
$user           = $user ?? null;
$customers      = $customers ?? [];
$pagination     = $pagination ?? null;
