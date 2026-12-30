<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class TarikKomponenEpurchasing extends Command
{
    protected $signature = 'epurchasing:tarik-komponen';
    protected $description = 'Menarik data komponen epurchasing';

    public function handle()
    {
        $this->info('Mengambil data dari tabel tarik.epurchasingv5...');

        $distributor = DB::table('tarik.epurchasingv5')->groupBy('kd_penyedia_distributor')->pluck('kd_penyedia_distributor')->values();
        $komoditas   = DB::table('tarik.epurchasingv5')->groupBy('kd_komoditas')->pluck('kd_komoditas')->values();
        $produk      = DB::table('tarik.epurchasingv5')->groupBy('kd_produk')->pluck('kd_produk')->values();
        $penyedia    = DB::table('tarik.epurchasingv5')->groupBy('kd_penyedia')->pluck('kd_penyedia')->values();

        // Ambil Satker (langsung karena tidak looping)
        $this->ambilDanSimpanData('Ecat-InstansiSatker');

        // Ambil dan simpan koleksi untuk masing-masing entitas
        $this->ambilKoleksiDanSimpan('v1-ekatalog-archive-komoditas-detail', $komoditas, '{kode_komoditas}');
        $this->ambilKoleksiDanSimpan('v1-ekatalog-archive-penyedia-detail', $penyedia, '{kode_penyedia}');
        $this->ambilKoleksiDanSimpan('v1-ekatalog-archive-penyedia-distributor-detail', $distributor, '{kode_distributor}');
        // $this->ambilKoleksiDanSimpan('Ecat-ProdukDetail', $produk, '{kode_produk}');

        $this->info('Proses selesai.');
    }

    private function ambilDanSimpanData(string $taskName, array $replacements = [])
    {
        $task = DB::table('tools.task_isb')->where('name', $taskName)->first();
        if (!$task) {
            $this->error("Task {$taskName} tidak ditemukan.");
            return;
        }

        $template = $task->endpoint_isb ?? $task->endpoint;
        $baseUrl  = $task->endpoint_isb ? env('ISB_URL') : env('ISB_LOKAL_URL');

        $endpoint = $template;
        foreach ($replacements as $key => $value) {
            $endpoint = str_replace($key, $value, $endpoint);
        }

        $url = $baseUrl . $endpoint;
        $response = Http::get($url);
        $status = $response->status();

        if ($response->successful()) {
            $data = $response->json();
            $filePath = "isb/{$task->tahun}/{$task->name}.json";
            Storage::disk('integrasi')->put($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $this->info("✅ Berhasil: {$taskName} disimpan di {$filePath}");
        } else {
            $this->error("❌ Gagal: {$taskName} dari {$url} (Status: {$status})");
        }

        DB::table('tools.task_isb')->where('name', $taskName)->update([
            'connection'     => $status,
            'last_data_pull' => now(),
        ]);
    }

    private function ambilKoleksiDanSimpan(string $taskName, $listKode, string $placeholder)
    {
        $task = DB::table('tools.task_isb')->where('name', $taskName)->first();
        if (!$task) {
            $this->error("Task {$taskName} tidak ditemukan.");
            return;
        }

        $template = $task->endpoint_isb ?? $task->endpoint;
        $baseUrl  = $task->endpoint_isb ? env('ISB_URL') : env('ISB_LOKAL_URL');

        $kumpulanData = collect();

        $this->info("⏳ Mengambil koleksi {$taskName}...");
        $this->output->progressStart(count($listKode));

        foreach ($listKode as $kode) {
            $endpoint = str_replace($placeholder, $kode, $template);
            $url = $baseUrl . $endpoint;

            try {
                $response = Http::timeout(15)->retry(3, 2000)->get($url);
                $status = $response->status();

                if ($response->successful()) {
                    $data = $response->json();

                    // Jika array berisi banyak data, ambil hanya indeks ke-0
                    if (is_array($data)) {
                        if (isset($data[0]) && is_array($data[0])) {
                            $kumpulanData->push($data[0]); // hanya ambil item pertama
                        } else {
                            $kumpulanData->push($data); // data tunggal langsung
                        }
                    }
                } else {
                    $this->warn("⚠️ {$taskName} - kode {$kode} gagal (Status: {$status})");
                }
            } catch (\Exception $e) {
                $this->warn("❌ {$taskName} - kode {$kode} error: " . $e->getMessage());
            }

            $this->output->progressAdvance();
        }

        $this->output->progressFinish();

        // Deduplikasi berdasarkan isi array (semua field)
        $uniqueData = $kumpulanData
            ->map(fn($item) => json_encode($item)) // convert ke string
            ->unique()                            // hapus duplikat
            ->map(fn($item) => json_decode($item, true)) // convert balik ke array
            ->values();

        $filePath = "isb/{$task->tahun}/{$task->name}.json";
        Storage::disk('integrasi')->put($filePath, json_encode($uniqueData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->info("📁 Koleksi {$taskName} disimpan di {$filePath}");

        DB::table('tools.task_isb')->where('name', $taskName)->update([
            'connection'     => 200,
            'last_data_pull' => now(),
        ]);
    }

}
