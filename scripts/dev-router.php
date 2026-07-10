<?php

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . '/../public' . $path;

if ($path !== '/' && is_file($file)) {
    return false;
}

$vendorBoot = __DIR__ . '/../vendor/codeigniter4/framework/system/Boot.php';
if (is_file($vendorBoot)) {
    require __DIR__ . '/../public/index.php';
    return true;
}

header('Content-Type: text/html; charset=UTF-8');
echo <<<'HTML'
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Café Selong - Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h1 class="h4">SPK Café Selong SMART + ROC</h1>
            <p class="mb-3">Server dev npm sudah berjalan. Dependensi CodeIgniter 4 belum tersedia di folder <code>vendor/</code>.</p>
            <ol>
                <li>Jalankan <code>composer install</code> saat akses Packagist tersedia.</li>
                <li>Salin <code>env</code> menjadi <code>.env</code> dan sesuaikan database MySQL.</li>
                <li>Jalankan <code>php spark migrate</code> dan <code>php spark db:seed SampleSeeder</code>.</li>
                <li>Jalankan lagi <code>npm run dev</code> untuk membuka aplikasi CI4 penuh.</li>
            </ol>
        </div>
    </div>
</div>
</body>
</html>
HTML;
return true;
