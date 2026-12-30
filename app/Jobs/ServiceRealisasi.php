<?php

namespace App\Jobs;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ServiceRealisasi implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }

    public function handle(): void
    {
        DB::beginTransaction();
        try {
            $task = DB::table('tools.task_sti')->where('id', $this->id)->first();

            if (!$task) {
                Log::error("Task dengan ID {$this->id} tidak ditemukan.");
                return;
            }

            $filePath = Str::replace(['{tahun}', '{initial}'], [$task->tahun, $task->initial], $task->path);

            if (!Storage::disk('integrasi')->exists($filePath)) {
                Log::error("File tidak ditemukan: {$filePath}");
                return;
            }

            $fileContent = Storage::disk('integrasi')->get($filePath);
            $dataList = json_decode($fileContent, true);

            $rekening = collect($dataList)
                    ->map(fn($item) => [
                        'kode_rekening' => $item['kode_rekening'],
                        'nama_rekening' => $item['nama_rekening'],
                    ])
                    ->unique('kode_rekening')
                    ->values(); 

            foreach ($rekening as $value) {
                list($kodeakun, $kodekelompok, $kodejenis, $kodeobjek, $koderincianobjek, $kodesubrincianobjek) = explode('.', $value['kode_rekening']);
                $insertRekening = [
                    "tahun"                 => (int)$task->tahun,
                    "kodeakun"              => (int)$kodeakun,
                    "kodekelompok"          => (int)$kodekelompok,
                    "kodejenis"             => (int)$kodejenis,
                    "kodeobjek"             => (int)$kodeobjek,
                    "koderincianobjek"      => (int)$koderincianobjek,
                    "kodesubrincianobjek"   => (int)$kodesubrincianobjek,
                    "urairekening"          => $value['nama_rekening'],
                    "koderekening_str"      => $value['kode_rekening'],
                    "ket_init"              => 'serve'
                ];

                DB::table('master.rekening')->upsert(
                    $insertRekening,
                    ['tahun', 'kodeakun', 'kodekelompok', 'kodejenis', 'kodeobjek', 'koderincianobjek', 'kodesubrincianobjek'], // Kolom unik
                    ['urairekening', 'ket_init']
                );
            }            

            $date = Carbon::createFromFormat('m-Y', $task->initial);
            $kodeskun = $task->tipe == 'sp2d' ? 5 : ($task->tipe == 'pendapatan' ? 4 : 0);

            DB::table($task->table_exist)
                ->where('tahun', $task->tahun)
                ->where('kodeakun', $kodeskun)
                ->whereBetween('tanggal', [
                    $date->startOfMonth()->format('Y-m-d'),
                    $date->endOfMonth()->format('Y-m-d')
                ])
                ->where('manual', 0)
                ->delete();

            DB::statement(
                "SELECT transaksi.inject_realkeu_sti_v2(:in_data, :in_tahun, :is_delete)",
                [
                    'in_data'   => json_encode($dataList),
                    'in_tahun'  => $task->tahun,
                    'is_delete' => 0,
                ]
            );

            DB::table('tools.task_sti')->where('id', $this->id)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            DB::commit();
            Log::info("Job Service Realisasi (ID: {$this->id}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();
            DB::table('tools.task_sti')->where('id', $this->id)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job Service Realisasi (ID: {$this->id}): " . $e->getMessage());
        }
    }
}
