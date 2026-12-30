<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$data = \Illuminate\Support\Facades\DB::table('master.jenispengadaan')->get()->toArray();
print_r($data);
