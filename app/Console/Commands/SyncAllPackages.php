<?php

namespace App\Console\Commands;

use App\Jobs\PaketSirup;
use App\Jobs\EpurchasingV5;
use App\Jobs\EpurchasingV6;
use App\Jobs\PaketSpseTender;
use Illuminate\Console\Command;
use App\Jobs\PaketSirupAnggaran;
use App\Jobs\PaketSpseNonTender;
use App\Jobs\PencatatanNonTender;
use App\Jobs\PencatatanSwakelola;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncAllPackages extends Command
{
    protected $signature = 'sync:all-packages {--tahun=}';
    protected $description = 'Menarik seluruh data paket secara otomatis berdasarkan jenis task ISB';

    public function handle()
    {
        $tahun = $this->option('tahun') ?? now()->year;

        $tasks = DB::table('tools.task_isb')
            ->where('tahun', $tahun)
            ->where('is_sync', true)
            ->get();

        if ($tasks->isEmpty()) {
            $this->info("Tidak ada task yang perlu disinkronkan untuk tahun $tahun.");
            return;
        }

        foreach ($tasks as $task) {
            $this->info("Menjalankan sinkronisasi ID {$task->id} dengan jenis {$task->name}...");

            DB::beginTransaction();
            try {
                DB::table('tools.task_isb')->where('id', $task->id)->update([
                    'sync_status' => 'proses'
                ]);

                match ($task->name) {
                    'v1-rup-paket-swakelola-terumumkan', 'rup.paket-swakelola-terumumkan' => PaketSirup::dispatch($task->id),
                    'v1-rup-paket-penyedia-terumumkan', 'rup.paket-penyedia-terumumkan'   => PaketSirup::dispatch($task->id),
                    'v1-rup-paket-anggaran-penyedia', 'rup.paket-anggaran-penyedia'       => PaketSirupAnggaran::dispatch($task->id),
                    'v1-rup-paket-anggaran-swakelola', 'rup.paket-anggaran-swakelola'     => PaketSirupAnggaran::dispatch($task->id),
                    'v1-tender-non-tender-pengumuman'                                     => PaketSpseNonTender::dispatch($task->id),
                    'v1-tender-pengumuman'                                                => PaketSpseTender::dispatch($task->id),
                    'v1-tender-pencatatan-non-tender'                                     => PencatatanNonTender::dispatch($task->id),
                    'v1-tender-pencatatan-swakelola'                                      => PencatatanSwakelola::dispatch($task->id),
                    'v1-ekatalog-archive-paket-e-purchasing'                              => EpurchasingV5::dispatch($task->id),
                    'v1-ekatalog-paket-e-purchasing'                                      => EpurchasingV6::dispatch($task->id),
                    default                                                               => Log::warning("Jenis data '{$task->name}' tidak dikenali untuk task ID {$task->id}")
                };

                DB::commit();
                $this->info("Sinkronisasi untuk task ID {$task->id} berhasil dikirim ke queue.");
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Gagal memproses task ID {$task->id}: {$e->getMessage()}");

                DB::table('tools.task_isb')->where('id', $task->id)->update([
                    'sync_status' => 'gagal'
                ]);
            }
        }

        $this->info("Sinkronisasi selesai diproses.");
    }
}
