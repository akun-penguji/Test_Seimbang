<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class AnggaranService extends Command
{
    protected $signature = 'anggaran:pull';
    protected $description = 'Mengambil data anggaran dari layanan eksternal';

    public function handle()
    {
        $tasks = DB::table('tools.task_anggaran')->orderBy('id')->get();

        if ($tasks->isEmpty()) {
            $this->info("⚠ Tidak ada data yang perlu diproses.");
            return;
        }

        $totalTasks = $tasks->count();
        $this->info("📌 Ditemukan {$totalTasks} tugas yang akan diproses.");

        $bar = $this->output->createProgressBar($totalTasks);
        $bar->start();

        foreach ($tasks as $task) {
            $this->line("\n🔄 Memproses: {$task->id_history}. {$task->versi}");

            $this->fetchAndStoreData($task, 'master_skpd');
            $this->fetchAndStoreData($task, 'master_rekening');
            $this->fetchAndStoreData($task, 'anggaran_kegiatan');
            $this->fetchAndStoreData($task, 'anggaran_belanja');

            $bar->advance();
        }

        $bar->finish();
        $this->info("\n🎉 Semua tugas telah selesai diproses!");
    }

    private function fetchAndStoreData($task, $endpoint)
    {
        $url = env('SERVICES_SEDOT_URL') . "/api/v1/{$endpoint}";
        $response = Http::withHeaders([
            'X-API-KEY'    => env('SERVICES_SEDOT_API_KEY'),
            'Content-Type' => 'application/json',
        ])->withoutVerifying()->post($url, [
            'tahun'     => $task->tahun,
            'kodepemda' => env('KODE_PEMDA'),
            'id_history'=> $task->id_history
        ]);

        if ($response->successful()) {
            $data = $response->json()['data'] ?? [];
            $filePath = "sedot/{$task->tahun}/{$task->id_history}_{$task->jenis_akun}/{$endpoint}.json";

            Storage::disk('integrasi')->put($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->info("✅ Berhasil: Data disimpan di {$filePath}");
        } else {
            $this->error("❌ Gagal: Tidak dapat mengambil data dari {$url} (Status: {$response->status()})");
        }
    }
}
