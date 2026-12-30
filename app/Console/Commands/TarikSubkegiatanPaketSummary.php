<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TarikSubkegiatanPaketSummary extends Command
{
    protected $signature = 'paket:subkegiatan-summary {--tahun=}';

    protected $description = 'Tarik data Subkegiatan Paket Summary dan simpan ke micro-data/kontrol_pagu/{tahun}';

    public function handle()
    {
        $tahunOption = $this->option('tahun');

        if ($tahunOption) {
            $tahunList = [(int) $tahunOption];
        } else {
            $tahunSekarang = now()->year;
            $bulanSekarang = now()->month;

            $tahunList = [$tahunSekarang];

            if ($bulanSekarang === 1) {
                $tahunList[] = $tahunSekarang - 1;
            }
        }

        foreach ($tahunList as $tahun) {
            $this->info("=================================");
            $this->info("Menarik data Kontrol Pagu tahun {$tahun}");
            $this->info("=================================");

            $skpds = DB::select(
                "SELECT * FROM public.status_pemaketan_kegiatan_0(?)",
                [$tahun]
            );

            $result = [];
            $no1 = 1;

            foreach ($skpds as $skpd) {
                $programs = DB::select(
                    "SELECT * FROM public.status_pemaketan_kegiatan_1(?, ?)",
                    [$tahun, $skpd->kodeskpd]
                );

                $programArr = [];
                $no2 = 1;

                foreach ($programs as $program) {
                    $kegiatans = DB::select(
                        "SELECT * FROM public.status_pemaketan_kegiatan_2(?, ?, ?, ?)",
                        [
                            $tahun,
                            $program->kodeskpd,
                            $program->kodebidang,
                            $program->kodeprogram
                        ]
                    );

                    $kegiatanArr = [];
                    $no3 = 1;

                    foreach ($kegiatans as $kegiatan) {
                        $subkegiatans = DB::select(
                            "SELECT * FROM public.status_pemaketan_kegiatan_3(?, ?, ?, ?, ?)",
                            [
                                $tahun,
                                $kegiatan->kodeskpd,
                                $kegiatan->kodebidang,
                                $kegiatan->kodeprogram,
                                $kegiatan->kodekegiatan
                            ]
                        );

                        $subArr = [];
                        $no4 = 1;

                        foreach ($subkegiatans as $sub) {
                            $subArr[] = [
                                'level'       => 4,
                                'nomor'       => $no4++,
                                'kode'        => $sub->kodesubkegiatan,
                                'uraian'      => $sub->uraisubkegiatan,
                                'pagu'        => (float) $sub->pagu,
                                'jumlahpaket' => (int) $sub->jumlahpaket,
                                'pagupaket'   => (float) $sub->pagupaket,
                                'sisa'        => (float) $sub->sisa,
                            ];
                        }

                        $kegiatanArr[] = [
                            'level'       => 3,
                            'nomor'       => $no3++,
                            'kode'        => $kegiatan->kodekegiatan,
                            'uraian'      => $kegiatan->uraikegiatan,
                            'pagu'        => (float) $kegiatan->pagu,
                            'jumlahpaket' => (int) $kegiatan->jumlahpaket,
                            'pagupaket'   => (float) $kegiatan->pagupaket,
                            'sisa'        => (float) $kegiatan->sisa,
                            'children'    => $subArr
                        ];
                    }

                    $programArr[] = [
                        'level'       => 2,
                        'nomor'       => $no2++,
                        'kode'        => $program->kodeprogram,
                        'uraian'      => $program->uraiprogram,
                        'pagu'        => (float) $program->pagu,
                        'jumlahpaket' => (int) $program->jumlahpaket,
                        'pagupaket'   => (float) $program->pagupaket,
                        'sisa'        => (float) $program->sisa,
                        'children'    => $kegiatanArr
                    ];
                }

                $result[] = [
                    'level'       => 1,
                    'nomor'       => $no1++,
                    'kode'        => $skpd->kodeskpd,
                    'uraian'      => $skpd->uraiskpd,
                    'pagu'        => (float) $skpd->pagu,
                    'jumlahpaket' => (int) $skpd->jumlahpaket,
                    'pagupaket'   => (float) $skpd->pagupaket,
                    'sisa'        => (float) $skpd->sisa,
                    'children'    => $programArr
                ];
            }

            $directory = "kontrol_pagu/{$tahun}";
            $filename  = "subkegiatan_paket_summary.json";

            Storage::disk('micro-data')->makeDirectory($directory);

            $payload = [
                'last_update' => \Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i:s') . ' WIB',
                'data'        => $result
            ];

            Storage::disk('micro-data')->put(
                "{$directory}/{$filename}",
                json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            $this->info("✔ File tersimpan: micro-data/{$directory}/{$filename}");
            $this->info("✔ Total SKPD: " . count($result));
        }

        $this->info("SELESAI SEMUA ✅");

        return Command::SUCCESS;
    }
}
