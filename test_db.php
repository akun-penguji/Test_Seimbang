<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $data = \App\Models\Pekerjaan\PaketPekerjaan\PaketPenyelesaian::select(
        "tahun",
        "kodeskpd",
        "kodebidang",
        "kodeprogram",
        "kodekegiatan",
        "kodesubkegiatan",
        "kodepekerjaan",
        "tanggal_bast",
        "nomor_bast",
        "tanggal_bap",
        "nomor_bap",
        "file_bast",
        "file_bap",
        "created_at",
        "updated_at"
    )->first();
    echo "Success\n";
    print_r($data);
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
