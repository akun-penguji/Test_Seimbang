<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DthrthService extends Command
{
    protected $signature = 'dthrth:pull';
    protected $description = 'Mengambil data DTH/RTH dari layanan eksternal';

    public function handle()
    {
        $tasks = DB::table('tools.task_dthrth')->orderBy('id')->get();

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

            $this->fetchAndStoreData($task, 'realkeujurnalrincian');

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
            'id_history'=> $task->id_history,
            'kodepemda' => env('KODE_PEMDA'),
        ]);

        if ($response->successful()) {
            $data = $response->json()['data'] ?? [];
            $filePath = "sedot/{$task->tahun}/{$task->id_history}_jurnal/{$endpoint}.json";

            Storage::disk('integrasi')->put($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->info("✅ Berhasil: Data disimpan di {$filePath}");
        } else {
            $this->error("❌ Gagal: Tidak dapat mengambil data dari {$url} (Status: {$response->status()})");
        }
    }
}
