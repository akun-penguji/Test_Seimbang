<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Client\ConnectionException;

class PullDataIsb extends Command
{

    protected $signature = 'isb:pull';
    protected $description = 'Menarik data dari API ISB dan menyimpannya sebagai file JSON';

    public function handle()
    {
        $tasks = DB::table('tools.task_isb')->where('run', true)->orderBy('id')->get();

        if ($tasks->isEmpty()) {
            $this->info("⚠ Tidak ada data yang perlu diproses.");
            return;
        }

        $totalTasks = $tasks->count();
        $this->info("📌 Ditemukan {$totalTasks} tugas yang akan diproses.");

        $bar = $this->output->createProgressBar($totalTasks);
        $bar->start();

        foreach ($tasks as $task) {
            $this->line("\n🔄 Memproses: {$task->name}");
            
            if($task->endpoint_isb != NULL){
                $endpoint = env('ISB_URL') . str_replace('{tahun}', $task->tahun, $task->endpoint_isb);
            }else{
                $endpoint = env('ISB_LOKAL_URL') . str_replace('{tahun}', $task->tahun, $task->endpoint);
            }

            try {
                $response = Http::timeout(10000) // ⏱ maksimal 10 detik
                    ->retry(0)                // ❌ tidak retry, langsung skip
                    ->get($endpoint);

                $status = $response->status();

                if ($response->successful()) {
                    $data = $response->json();

                    $filePath = "isb/{$task->tahun}/{$task->name}.json";

                    Storage::disk('integrasi')->put(
                        $filePath,
                        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                    );

                    $this->info("✅ Berhasil: Data disimpan di {$filePath}");
                } else {
                    $this->error("❌ Gagal: {$endpoint} (Status: {$status})");
                }

            } catch (ConnectionException $e) {
                // ⏱ timeout / koneksi lambat
                $status = 408; // Request Timeout
                $this->warn("⏭ Timeout: {$endpoint} → dilewati");

            } catch (\Throwable $e) {
                // error lain (500, DNS, dll)
                $status = 500;
                $this->error("❌ Error: {$task->name} → {$e->getMessage()}");
            }

            DB::table('tools.task_isb')->where('id', $task->id)->update([
                'connection'    => $status,
                'last_data_pull'=> now(),
            ]);

            $bar->advance();
        }

        $bar->finish();
        $this->info("\n🎉 Semua tugas telah selesai diproses!");
        return 0;
    }
}
