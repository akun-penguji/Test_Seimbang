<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;

class PullDataIsbV3 extends Command
{

    protected $signature = 'isb3:pull {--force : Force refresh semua data}';
    protected $description = 'Menarik data dari API ISB V3 dan menyimpannya sebagai file JSON';

    public function handle()
    {
        $force = $this->option('force');
        $apiKey = env('ISB3_API_KEY'); // Ambil API Key dari environment
        
        if (empty($apiKey)) {
            $this->error("❌ ISB3_API_KEY tidak ditemukan di file .env");
            return 1;
        }
        
        $tasks = DB::table('tools.task_isb')->where('run', true)->orderBy('id')->get();

        if ($tasks->isEmpty()) {
            $this->info("⚠ Tidak ada data yang perlu diproses.");
            return 0;
        }

        $totalTasks = $tasks->count();
        $successCount = 0;
        $failCount = 0;
        $timeoutCount = 0;
        
        $this->info("📌 Ditemukan {$totalTasks} tugas yang akan diproses.");
        if ($force) {
            $this->warn("⚠ Mode FORCE diaktifkan - akan memaksa update semua data");
        }

        $bar = $this->output->createProgressBar($totalTasks);
        $bar->start();

        foreach ($tasks as $index => $task) {
            $this->line("\n🔄 Memproses: {$task->name}");
            $this->line("   📅 Tahun: {$task->tahun}");
            if ($task->kd_klpd) {
                $this->line("   🏢 Kode KLPD: {$task->kd_klpd}");
            }
            
            // Bangun endpoint untuk V3
            $baseUrl = env('ISB3_URL', 'http://agungwicaksono.id');
            $path = $task->endpoint ?? '/helix/partner_api.php';
            $endpoint = rtrim($baseUrl, '/') . $path;
            
            // Tambahkan query parameters sesuai format API V3
            $queryParams = [
                'endpoint' => $task->name
            ];
            
            // Parameter tahun (wajib)
            if (!empty($task->tahun)) {
                $queryParams['tahun'] = $task->tahun;
            }
            
            // Parameter kode_klpd (opsional)
            if (isset($task->kode_klpd) && !empty($task->kode_klpd)) {
                $queryParams['kode_klpd'] = $task->kode_klpd;
            } elseif (isset($task->kd_klpd) && !empty($task->kd_klpd)) {
                $queryParams['kode_klpd'] = $task->kd_klpd;
            }

            try {
                // Ambil semua data dengan paginasi (menggunakan x-api-key dan query params)
                $allData = $this->fetchAllData($endpoint, $task, $apiKey, $queryParams);
                
                if ($allData !== false && !empty($allData)) {
                    // Siapkan direktori
                    $directory = "isb/{$task->tahun}";
                    Storage::disk('integrasi')->makeDirectory($directory);
                    
                    // Simpan data dalam 1 file JSON
                    $filePath = "{$directory}/{$task->name}.json";
                    
                    // Siapkan metadata untuk disimpan bersama data
                    
                    Storage::disk('integrasi')->put(
                        $filePath,
                        json_encode($allData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                    );
                    
                    $this->info("✅ Berhasil: " . count($allData) . " record disimpan di {$filePath}");
                    $successCount++;
                    $status = 200;
                    
                } elseif ($allData === false) {
                    $this->error("❌ Gagal mengambil data dari {$endpoint}");
                    $failCount++;
                    $status = 500;
                } else {
                    $this->warn("⚠ Tidak ada data untuk {$task->name}");
                    $status = 204; // No Content
                }

            } catch (ConnectionException $e) {
                $status = 408; // Request Timeout
                $timeoutCount++;
                Log::warning('ISB Connection timeout', [
                    'endpoint' => $endpoint,
                    'task_name' => $task->name,
                    'task_id' => $task->id,
                    'tahun' => $task->tahun,
                    'kd_klpd' => $task->kd_klpd,
                    'error' => $e->getMessage()
                ]);
                $this->warn("⏭ Timeout: {$endpoint} → dilewati");

            } catch (\Illuminate\Http\Client\RequestException $e) {
                $status = $e->response->status() ?? 500;
                $failCount++;
                Log::error('ISB HTTP Error', [
                    'task' => $task->name,
                    'endpoint' => $endpoint,
                    'tahun' => $task->tahun,
                    'kd_klpd' => $task->kd_klpd,
                    'status' => $status,
                    'error' => $e->getMessage()
                ]);
                $this->error("❌ HTTP Error: {$task->name} → Status: {$status}");

            } catch (\Throwable $e) {
                $status = 500;
                $failCount++;
                Log::error('ISB Pull Error', [
                    'task' => $task->name,
                    'endpoint' => $endpoint,
                    'tahun' => $task->tahun,
                    'kd_klpd' => $task->kd_klpd,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                $this->error("❌ Error: {$task->name} → {$e->getMessage()}");
            }

            // Update status task
            if ($force || isset($status)) {
                DB::table('tools.task_isb')->where('id', $task->id)->update([
                    'connection'    => $status ?? 500,
                    'last_data_pull'=> now(),
                ]);
            }

            $bar->advance();
            
            // Delay 1 detik antar request, kecuali task terakhir
            if ($index < $totalTasks - 1) {
                sleep(1);
            }
        }

        $bar->finish();
        $this->newLine(2);
        
        // Tampilkan statistik
        $this->table(
            ['Total Tugas', 'Berhasil', 'Gagal', 'Timeout'],
            [[$totalTasks, $successCount, $failCount, $timeoutCount]]
        );
        
        $this->info("🎉 Semua tugas telah selesai diproses!");
        return 0;
    }

    /**
     * Mengambil semua data dengan menangani paginasi dan X-API-KEY

     * 
     * @param string $endpoint
     * @param object $task
     * @param string $token
     * @param array $queryParams
     * @return array|false
     */
    protected function fetchAllData($endpoint, $task, $token, $queryParams = [])
    {
        $this->line("   🔑 Menggunakan X-API-KEY Authentication");
        if (!empty($queryParams)) {
            $this->line("   📝 Query Parameters: " . json_encode($queryParams));
        }
        
        $url = $endpoint;
        if (!empty($queryParams)) {
            $url .= (parse_url($url, PHP_URL_QUERY) ? '&' : '?') . http_build_query($queryParams);
        }
        
        $this->line("   🌐 URL: {$url}");
        
        try {
            $response = Http::timeout(60) // Perpanjang timeout karena data mungkin besar
                ->retry(3, 1000) // Retry 3x dengan delay 1 detik
                ->withHeaders(['x-api-key' => $token])
                ->get($url);
            
            if (!$response->successful()) {
                Log::warning('Gagal mengambil data dari API', [
                    'url' => $url,
                    'status' => $response->status(),
                    'task' => $task->name,
                    'tahun' => $task->tahun,
                    'kd_klpd' => $task->kd_klpd,
                    'response_body' => $response->body()
                ]);
                return false;
            }
            
            $result = $response->json();
            
            // Validasi struktur response untuk V3
            if (!isset($result['data'])) {
                Log::warning('API tidak mengembalikan field data', [
                    'task' => $task->name,
                    'tahun' => $task->tahun,
                    'kd_klpd' => $task->kd_klpd,
                    'response' => $result
                ]);
                return false;
            }
            
            // Ambil data dari response
            $data = $result['data'] ?? [];
            
            $this->line("   📊 Total data terambil: " . count($data) . " record");
            
            return $data;
            
        } catch (ConnectionException $e) {
            Log::error('Connection error saat fetch data', [
                'url' => $url,
                'task' => $task->name,
                'tahun' => $task->tahun,
                'kd_klpd' => $task->kd_klpd,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}