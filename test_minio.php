<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$path = 'penyelesaian_pekerjaan/2026/1.05.0.00.0.00.04.0000/1.05.01/1.05.01.2.01/1.05.01.2.01.0001/1/6a83ce724c3cd-bast-Test.pdf';
$exists = \Illuminate\Support\Facades\Storage::disk('minio_dokumen')->exists($path);
echo "Exists: " . ($exists ? 'true' : 'false') . "\n";
if (!$exists) {
    // try to list files in the directory
    $dir = dirname($path);
    echo "Files in $dir:\n";
    $files = \Illuminate\Support\Facades\Storage::disk('minio_dokumen')->files($dir);
    print_r($files);
}
