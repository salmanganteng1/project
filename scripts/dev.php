<?php

$root = dirname(__DIR__);
$host = getenv('HOST') ?: '0.0.0.0';
$port = getenv('PORT') ?: '8080';
$vendorBoot = $root . '/vendor/codeigniter4/framework/system/Boot.php';

if (is_file($vendorBoot)) {
    passthru(sprintf('php %s serve --host %s --port %s', escapeshellarg($root . '/spark'), escapeshellarg($host), escapeshellarg($port)), $code);
    exit($code);
}

fwrite(STDERR, "CodeIgniter vendor belum terpasang. Menjalankan halaman panduan dev sementara.\n");
fwrite(STDERR, "Jalankan `composer install` ketika akses Packagist tersedia untuk mode CI4 penuh.\n");

passthru(sprintf('php -S %s:%s -t %s %s', escapeshellarg($host), escapeshellarg($port), escapeshellarg($root . '/public'), escapeshellarg($root . '/scripts/dev-router.php')), $code);
exit($code);
