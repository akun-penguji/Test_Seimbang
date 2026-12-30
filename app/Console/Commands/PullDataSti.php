<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PullDataSti extends Command
{

    protected $signature = 'sti:pull';
    protected $description = 'Menarik data realisasi keuangan SP2D dan Realisasi Pendapatan';

    public function handle()
    {
        $tasks = DB::table('tools.task_sti')->where('run', true)->orderBy('id')->get();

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

            $date = Carbon::createFromFormat('m-Y', $task->initial);
            $response = Http::get(env('STI_URL') . $task->endpoint, [
                'tahun'         => $task->tahun,
                'tanggal_awal'  => $date->startOfMonth()->format('d/m/Y'),
                'tanggal_akhir' => $date->endOfMonth()->format('d/m/Y'),
            ]);

            $status = $response->status();

            if ($response->successful()) {
                $data = $response->json()['data'] ?? [];

                $filePath = Str::replace(['{tahun}', '{initial}'], [$task->tahun, $task->initial], $task->path);

                Storage::disk('integrasi')->put($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                $this->info("✅ Berhasil: Data disimpan di {$filePath}");
            } else {
                $this->error("❌ Gagal: Tidak dapat mengambil data dari {$task->endpoint} (Status: {$status})");
            }

            DB::table('tools.task_sti')->where('id', $task->id)->update([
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
