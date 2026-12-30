<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PushService extends Command
{

    protected $signature = 'service:push {--tahun= : Tahun yang akan digunakan}';
    protected $description = 'Mengambil data master dari database dan menyimpannya ke dalam storage API.';

    public function handle()
    {
        $tahun = $this->option('tahun') ?? date('Y');

        $this->fetchAndSaveData($tahun, 'master_skpd', fn() => $this->getMasterSkpd($tahun));
        $this->fetchAndSaveData($tahun, 'master_program', fn() => $this->getMasterProgram($tahun));
        $this->fetchAndSaveData($tahun, 'master_kegiatan', fn() => $this->getMasterKegiatan($tahun));
        $this->fetchAndSaveData($tahun, 'master_subkegiatan', fn() => $this->getMasterSubKegiatan($tahun));
        $this->fetchAndSaveData($tahun, 'master_rekening', fn() => $this->getMasterRekening($tahun));
        $this->fetchAndSaveData($tahun, 'belanja', fn() => $this->getBelanja($tahun));
        $this->fetchAndSaveData($tahun, 'pendapatan', fn() => $this->getPendapatan($tahun));

        return 0;
    }

    private function fetchAndSaveData(string $tahun, string $filename, callable $queryCallback)
    {
        $data = $queryCallback();

        if (empty($data)) {
            $this->warn("Peringatan: Data untuk '{$filename}' pada tahun {$tahun} tidak ditemukan.");
            return;
        }

        try {
            $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            $this->error("Gagal mengonversi data '{$filename}' ke JSON: " . $e->getMessage());
            return;
        }

        $path = "service/{$tahun}/{$filename}.json";

        Storage::disk('api')->makeDirectory("service/{$tahun}");
        Storage::disk('api')->put($path, $jsonData);

        $this->info("Data '{$filename}' berhasil disimpan di: " . Storage::disk('api')->path($path));
    }

    private function getMasterSkpd(string $tahun)
    {
        return DB::select(
            "SELECT tahun, kodeskpd, uraiskpd, singkat 
             FROM master.skpd 
             WHERE tahun = :tahun
             ORDER BY tahun, kodeskpd",
            ['tahun' => $tahun]
        );
    }

    private function getMasterProgram(string $tahun)
    {
        return DB::select(
            "SELECT 
                p.tahun,
                p.kodeskpd,
                s.uraiskpd,
                p.kodebidang,
                b.uraibidang,
                p.kodeprogram,
                p.uraiprogram
             FROM master.program p
             LEFT JOIN master.skpd s 
                ON s.tahun = p.tahun AND s.kodeskpd = p.kodeskpd
             LEFT JOIN master.bidang b 
                ON b.tahun = p.tahun AND b.kodebidang = p.kodebidang
             WHERE p.tahun = :tahun
             ORDER BY p.tahun, p.kodeskpd, p.kodebidang, p.kodeprogram",
            ['tahun' => $tahun]
        );
    }

    private function getMasterKegiatan(string $tahun)
    {
        return DB::select(
            "SELECT 
                k.tahun,
                k.kodeskpd,
                s.uraiskpd,
                k.kodebidang,
                b.uraibidang,
                k.kodeprogram,
                p.uraiprogram,
                k.kodekegiatan,
                k.uraikegiatan 
            FROM master.kegiatan k 
            LEFT JOIN master.skpd s ON (s.tahun = k.tahun AND s.kodeskpd = k.kodeskpd)
            LEFT JOIN master.bidang b ON (b.tahun = k.tahun AND b.kodebidang = k.kodebidang)
            LEFT JOIN master.program p ON (p.tahun = k.tahun AND p.kodeskpd = k.kodeskpd AND p.kodebidang = k.kodebidang AND p.kodeprogram = k.kodeprogram)
            WHERE k.tahun = :tahun
            ORDER BY k.tahun, k.kodeskpd, k.kodebidang, k.kodeprogram, k.kodekegiatan",
            ['tahun' => $tahun]
        );
    }

    private function getMasterSubKegiatan(string $tahun)
    {
        return DB::select(
            "SELECT 
                sk.tahun,
                sk.kodeskpd,
                s.uraiskpd,
                sk.kodebidang,
                b.uraibidang,
                sk.kodeprogram,
                p.uraiprogram,
                sk.kodekegiatan,
                k.uraikegiatan,
                sk.kodesubkegiatan,
                sk.uraisubkegiatan 
            FROM master.subkegiatan sk 
            LEFT JOIN master.skpd s ON (s.tahun = sk.tahun AND s.kodeskpd = sk.kodeskpd)
            LEFT JOIN master.bidang b ON (b.tahun = sk.tahun AND b.kodebidang = sk.kodebidang)
            LEFT JOIN master.program p ON (p.tahun = sk.tahun AND p.kodeskpd = sk.kodeskpd AND p.kodebidang = sk.kodebidang AND p.kodeprogram = sk.kodeprogram)
            LEFT JOIN master.kegiatan k ON (k.tahun = sk.tahun AND k.kodeskpd = sk.kodeskpd AND k.kodebidang = sk.kodebidang AND k.kodeprogram = sk.kodeprogram AND k.kodekegiatan = sk.kodekegiatan)
            WHERE sk.tahun = :tahun
            ORDER BY sk.tahun, sk.kodeskpd, sk.kodebidang, sk.kodeprogram, sk.kodekegiatan, sk.kodesubkegiatan",
            ['tahun' => $tahun]
        );
    }

    private function getMasterRekening(string $tahun)
    {
        return DB::select(
            "SELECT 
                tahun,
                koderekening_str koderekening,
                kodeakun,
                kodekelompok,
                kodejenis,
                kodeobjek,
                koderincianobjek,
                kodesubrincianobjek,
                urairekening,
                keterangan 
            FROM master.rekening r 
            WHERE tahun = :tahun
            ORDER BY tahun, koderekening_str",
            ['tahun' => $tahun]
        );
    }

    private function getBelanja(string $tahun)
    {
        return DB::select(
            "select 
                vb.tahun,
                vb.kodeskpd,
                s.uraiskpd,
                vb.kodebidang,
                b.uraibidang,
                vb.kodeprogram,
                b.uraibidang,
                vb.kodekegiatan,
                k.uraikegiatan,
                vb.kodesubkegiatan,
                sk.uraisubkegiatan,
                vb.koderekening,
                r.urairekening,
                vb.pagu_p pagu
            from transaksi.view_belanja vb
            LEFT JOIN master.skpd s ON (s.tahun = vb.tahun AND s.kodeskpd = vb.kodeskpd)
            LEFT JOIN master.bidang b ON (b.tahun = vb.tahun AND b.kodebidang = vb.kodebidang)
            LEFT JOIN master.program p ON (p.tahun = vb.tahun AND p.kodeskpd = vb.kodeskpd AND p.kodebidang = vb.kodebidang AND p.kodeprogram = vb.kodeprogram)
            LEFT JOIN master.kegiatan k ON (k.tahun = vb.tahun AND k.kodeskpd = vb.kodeskpd AND k.kodebidang = vb.kodebidang AND k.kodeprogram = vb.kodeprogram AND k.kodekegiatan = vb.kodekegiatan)
            LEFT JOIN master.subkegiatan sk ON (sk.tahun = vb.tahun AND sk.kodeskpd = vb.kodeskpd AND sk.kodebidang = vb.kodebidang AND sk.kodeprogram = vb.kodeprogram AND sk.kodekegiatan = vb.kodekegiatan and sk.kodesubkegiatan = vb.kodesubkegiatan)
            left join master.rekening r on (r.tahun = vb.tahun and r.koderekening_str = vb.koderekening)
            where vb.tahun = :tahun
            and vb.pagu_p != 0
            order by vb.tahun, vb.kodeskpd, vb.kodebidang, vb.kodeprogram, vb.kodekegiatan, vb.kodesubkegiatan, vb.koderekening",
            ['tahun' => $tahun]
        );
    }

    private function getPendapatan(string $tahun)
    {
        return DB::select(
            "SELECT 
                p.tahun,
                p.kodeskpd,
                s.uraiskpd,
                r.koderekening_str AS koderekening,
                r.urairekening,
                p.pagu_p AS pagu
            FROM transaksi.pendapatan p 
            LEFT JOIN master.skpd s ON (s.tahun = p.tahun AND s.kodeskpd = p.kodeskpd)
            LEFT JOIN master.rekening r ON r.tahun = p.tahun AND r.kodeakun = p.kodeakun AND r.kodekelompok = p.kodekelompok AND r.kodejenis = p.kodejenis AND r.kodeobjek = p.kodeobjek AND r.koderincianobjek = p.koderincianobjek AND r.kodesubrincianobjek = p.kodesubrincianobjek
            WHERE p.tahun = :tahun
            ORDER BY p.tahun, p.kodeskpd, r.koderekening_str",
            ['tahun' => $tahun]
        );
    }
}
