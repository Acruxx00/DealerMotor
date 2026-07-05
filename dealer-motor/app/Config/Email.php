<?php

// app/Config/Email.php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public $fromEmail  = 'kimimaki05@gmail.com';
    public $fromName   = 'MotorHub Dealer';
    public $recipients  = [];

    public $protocol    = 'smtp';
    public $SMTPHost    = 'smtp.googlemail.com';
    public $SMTPUser    = 'kimimaki05@gmail.com';
    public $SMTPPass    = 'lqdizhkkafkfvbog'; // Gunakan App Password Google
    public $SMTPPort    = 465;
    public $SMTPCrypto  = 'ssl';
    public $SMTPTimeout = 5;
    public $SMTPKeepAlive = false;

    public $wordWrap = true;
    public $wrapChars = 76;
    public $mailType = 'html'; // Gunakan HTML agar email tampil bagus
    public $charset = 'UTF-8';
    public $validate = true;
    public $priority = 3;
    public $CRLF = "\r\n";
    public $newline = "\r\n";
    public $BCCBatchMode = false;
    public $BCCBatchSize = 200;
    public $DSN = false;
}
