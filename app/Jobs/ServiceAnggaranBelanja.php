<?php

namespace App\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ServiceAnggaranBelanja implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $id;
    private object|null $task;

    public function __construct(int $id)
    {
        $this->id = $id;
    }

    public function handle(): void
    {
        DB::beginTransaction();
        try {
            $this->task = DB::table('tools.task_anggaran')->where('id', $this->id)->first();
            
            if (!$this->task) {
                Log::error("Task dengan ID {$this->id} tidak ditemukan.");
                return;
            }

            $this->processData('master_skpd', ['tahun', 'kodeskpd'], ['uraiskpd'], 'master.skpd');
            $this->processData('master_rekening', ['tahun', 'kodeakun', 'kodekelompok', 'kodejenis', 'kodeobjek', 'koderincianobjek', 'kodesubrincianobjek'], ['urairekening', 'ket_init'], 'master.rekening');
            $this->processData('anggaran_kegiatan', ['tahun', 'kodeskpd', 'kodebidang', 'kodeprogram', 'kodekegiatan', 'kodesubkegiatan'], ['urai', 'lokasi'], 'transaksi.kegiatan');
            
            if($this->task->is_murni == true){
                DB::table('transaksi.belanja')->where('tahun', $this->task->tahun)->update([
                    'pagu'      => 0,
                    'pagu_p'    => 0
                ]);
                
                $this->insertMissingParents('anggaran_belanja');
                $this->processData('anggaran_belanja', ['tahun', 'kodeskpd', 'kodebidang', 'kodeprogram', 'kodekegiatan', 'kodesubkegiatan', 'kodeakun', 'kodekelompok', 'kodejenis', 'kodeobjek', 'koderincianobjek', 'kodesubrincianobjek'], ['pagu', 'pagu_p'], 'transaksi.belanja');
            }else{
                DB::table('transaksi.belanja')->where('tahun', $this->task->tahun)->update([
                    'pagu_p'    => 0
                ]);
                
                $this->insertMissingParents('anggaran_belanja');
                $this->processData('anggaran_belanja', ['tahun', 'kodeskpd', 'kodebidang', 'kodeprogram', 'kodekegiatan', 'kodesubkegiatan', 'kodeakun', 'kodekelompok', 'kodejenis', 'kodeobjek', 'koderincianobjek', 'kodesubrincianobjek'], ['pagu_p'], 'transaksi.belanja');
            }

            DB::table('tools.task_anggaran')->where('id', $this->id)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);
            
            DB::commit();
            Log::info("Job Service Anggaran (ID: {$this->id}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();
            DB::table('tools.task_anggaran')->where('id', $this->id)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);
            Log::error("Error pada Job Service Anggaran (ID: {$this->id}): " . $e->getMessage());
        }
    }

    private function processData(string $fileName, array $uniqueKeys, array $updateFields, string $tableName): void
    {
        $filePath = "sedot/{$this->task->tahun}/{$this->task->id_history}_{$this->task->jenis_akun}/{$fileName}.json";
        if (!Storage::disk('integrasi')->exists($filePath)) {
            Log::warning("File {$filePath} tidak ditemukan.");
            return;
        }

        $fileContent = Storage::disk('integrasi')->get($filePath);
        $data = json_decode($fileContent, true);
        
        if (!$data) {
            Log::warning("Data kosong atau tidak valid di {$filePath}.");
            return;
        }
        
        $collection = collect($data);
        
        $mappedData = $collection->map(function ($value) use ($uniqueKeys, $updateFields) {
            return $this->mapData($value, $uniqueKeys, $updateFields);
        })->unique(function ($item) use ($uniqueKeys) {
            $key = '';
            foreach ($uniqueKeys as $k) {
                $key .= ($item[$k] ?? '') . '|';
            }
            return $key;
        })->values()->toArray();

        if ($tableName === 'master.rekening') {
            DB::unprepared('ALTER TABLE master.rekening DISABLE TRIGGER tr_rekening_generate_kode');
        }

        try {
            foreach (array_chunk($mappedData, 1000) as $chunk) {
                DB::table($tableName)->upsert(
                    $chunk,
                    $uniqueKeys,
                    $updateFields
                );
            }
        } finally {
            if ($tableName === 'master.rekening') {
                DB::unprepared('ALTER TABLE master.rekening ENABLE TRIGGER tr_rekening_generate_kode');
                DB::unprepared("UPDATE master.rekening SET kodesubrincianobjek = kodesubrincianobjek WHERE koderekening_str IS NULL OR koderekening_str = ''");
            }
        }
    }

    private function mapData(array $value, array $uniqueKeys, array $updateFields): array
    {
        $mappedData = [];
        
        foreach (array_merge($uniqueKeys, $updateFields) as $field) {
            $mappedData[$field] = $value[$field] ?? null;
        }

        return $mappedData;
    }

    private function insertMissingParents(string $fileName): void
    {
        $filePath = "sedot/{$this->task->tahun}/{$this->task->id_history}_{$this->task->jenis_akun}/{$fileName}.json";
        if (!Storage::disk('integrasi')->exists($filePath)) return;

        $data = json_decode(Storage::disk('integrasi')->get($filePath), true);
        if (!$data) return;

        $collection = collect($data);

        // 1. SKPD
        $skpdData = $collection->map(function ($v) {
            return [
                'tahun' => $v['tahun'] ?? null,
                'kodeskpd' => $v['kodeskpd'] ?? null,
                'uraiskpd' => 'SKPD AUTO GENERATED'
            ];
        })->filter(fn($v) => !is_null($v['kodeskpd']))
          ->unique(fn($v) => "{$v['tahun']}|{$v['kodeskpd']}")
          ->values()->toArray();

        foreach (array_chunk($skpdData, 1000) as $chunk) {
            DB::table('master.skpd')->insertOrIgnore($chunk);
        }

        // 2. Kegiatan
        $kegiatanData = $collection->map(function ($v) {
            return [
                'tahun' => $v['tahun'] ?? null,
                'kodeskpd' => $v['kodeskpd'] ?? null,
                'kodebidang' => $v['kodebidang'] ?? null,
                'kodeprogram' => $v['kodeprogram'] ?? null,
                'kodekegiatan' => $v['kodekegiatan'] ?? null,
                'kodesubkegiatan' => $v['kodesubkegiatan'] ?? null,
                'urai' => 'KEGIATAN AUTO GENERATED',
                'lokasi' => ''
            ];
        })->filter(fn($v) => !is_null($v['kodesubkegiatan']))
          ->unique(fn($v) => implode('|', [$v['tahun'], $v['kodeskpd'], $v['kodebidang'], $v['kodeprogram'], $v['kodekegiatan'], $v['kodesubkegiatan']]))
          ->values()->toArray();

        foreach (array_chunk($kegiatanData, 1000) as $chunk) {
            DB::table('transaksi.kegiatan')->insertOrIgnore($chunk);
        }

        // 3. Rekening
        $rekeningData = $collection->map(function ($v) {
            return [
                'tahun' => $v['tahun'] ?? null,
                'kodeakun' => $v['kodeakun'] ?? null,
                'kodekelompok' => $v['kodekelompok'] ?? null,
                'kodejenis' => $v['kodejenis'] ?? null,
                'kodeobjek' => $v['kodeobjek'] ?? null,
                'koderincianobjek' => $v['koderincianobjek'] ?? null,
                'kodesubrincianobjek' => $v['kodesubrincianobjek'] ?? null,
                'urairekening' => 'REKENING AUTO GENERATED',
                'ket_init' => null
            ];
        })->filter(fn($v) => !is_null($v['kodesubrincianobjek']))
          ->unique(fn($v) => implode('|', [$v['tahun'], $v['kodeakun'], $v['kodekelompok'], $v['kodejenis'], $v['kodeobjek'], $v['koderincianobjek'], $v['kodesubrincianobjek']]))
          ->values()->toArray();

        DB::unprepared('ALTER TABLE master.rekening DISABLE TRIGGER tr_rekening_generate_kode');
        try {
            foreach (array_chunk($rekeningData, 1000) as $chunk) {
                DB::table('master.rekening')->insertOrIgnore($chunk);
            }
        } finally {
            DB::unprepared('ALTER TABLE master.rekening ENABLE TRIGGER tr_rekening_generate_kode');
            DB::unprepared("UPDATE master.rekening SET kodesubrincianobjek = kodesubrincianobjek WHERE koderekening_str IS NULL OR koderekening_str = ''");
        }
    }
}
