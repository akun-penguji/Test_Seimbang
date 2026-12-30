<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared("
        DROP FUNCTION IF EXISTS transaksi.get_target_keu_kumulatif_bulan(INTEGER, VARCHAR, INTEGER);
        CREATE OR REPLACE FUNCTION transaksi.get_target_keu_kumulatif_bulan(
            p_tahun INTEGER,
            p_kodeskpd VARCHAR,
            p_bulan INTEGER DEFAULT EXTRACT(MONTH FROM CURRENT_DATE)::INTEGER
        )
        RETURNS TABLE(
            tahun INTEGER,
            kodeskpd VARCHAR,
            uraiskpd VARCHAR,
            kodebidang VARCHAR,
            uraibidang VARCHAR,
            kodeprogram VARCHAR,
            uraiprogram VARCHAR,
            kodekegiatan VARCHAR,
            uraikegiatan VARCHAR,
            kodesubkegiatan VARCHAR,
            uraisubkegiatan VARCHAR,
            pagu NUMERIC,
            pagu_p NUMERIC,
            target_kumulatif NUMERIC,
            target_bulan_ini NUMERIC,
            sisa_target NUMERIC
        ) AS $$
        BEGIN
            RETURN QUERY
            WITH target_agregasi AS (
                SELECT 
                    pr.tahun,
                    pr.kodeskpd,
                    pr.kodebidang,
                    pr.kodeprogram,
                    pr.kodekegiatan,
                    pr.kodesubkegiatan,
                    SUM(pr.pagu)::NUMERIC AS pagu,
                    SUM(pr.pagu_p)::NUMERIC AS pagu_p,
                    -- Hitung target kumulatif sampai bulan yang diminta
                    (SUM(CASE WHEN p_bulan >= 1 THEN pr.targetkeu_1 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 2 THEN pr.targetkeu_2 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 3 THEN pr.targetkeu_3 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 4 THEN pr.targetkeu_4 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 5 THEN pr.targetkeu_5 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 6 THEN pr.targetkeu_6 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 7 THEN pr.targetkeu_7 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 8 THEN pr.targetkeu_8 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 9 THEN pr.targetkeu_9 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 10 THEN pr.targetkeu_10 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 11 THEN pr.targetkeu_11 ELSE 0 END) +
                     SUM(CASE WHEN p_bulan >= 12 THEN pr.targetkeu_12 ELSE 0 END))::NUMERIC AS target_kumulatif,
                    -- Target bulan ini
                    (SUM(CASE p_bulan
                        WHEN 1 THEN pr.targetkeu_1
                        WHEN 2 THEN pr.targetkeu_2
                        WHEN 3 THEN pr.targetkeu_3
                        WHEN 4 THEN pr.targetkeu_4
                        WHEN 5 THEN pr.targetkeu_5
                        WHEN 6 THEN pr.targetkeu_6
                        WHEN 7 THEN pr.targetkeu_7
                        WHEN 8 THEN pr.targetkeu_8
                        WHEN 9 THEN pr.targetkeu_9
                        WHEN 10 THEN pr.targetkeu_10
                        WHEN 11 THEN pr.targetkeu_11
                        WHEN 12 THEN pr.targetkeu_12
                        ELSE 0 END))::NUMERIC AS target_bulan_ini,
                    -- Sisa target dari bulan berikutnya
                    (SUM(pr.pagu) - (
                        SUM(CASE WHEN p_bulan >= 1 THEN pr.targetkeu_1 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 2 THEN pr.targetkeu_2 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 3 THEN pr.targetkeu_3 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 4 THEN pr.targetkeu_4 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 5 THEN pr.targetkeu_5 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 6 THEN pr.targetkeu_6 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 7 THEN pr.targetkeu_7 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 8 THEN pr.targetkeu_8 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 9 THEN pr.targetkeu_9 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 10 THEN pr.targetkeu_10 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 11 THEN pr.targetkeu_11 ELSE 0 END) +
                        SUM(CASE WHEN p_bulan >= 12 THEN pr.targetkeu_12 ELSE 0 END)
                    ))::NUMERIC AS sisa_target
                FROM transaksi.pekerjaan_realisasi pr 
                WHERE pr.tahun = p_tahun
                    AND pr.kodeskpd = p_kodeskpd
                GROUP BY 
                    pr.tahun,
                    pr.kodeskpd,
                    pr.kodebidang,
                    pr.kodeprogram,
                    pr.kodekegiatan,
                    pr.kodesubkegiatan
            )
            SELECT 
                t.tahun::INTEGER,
                t.kodeskpd::VARCHAR,
                s2.uraiskpd::VARCHAR,
                t.kodebidang::VARCHAR,
                b.uraibidang::VARCHAR,
                t.kodeprogram::VARCHAR,
                p.uraiprogram::VARCHAR,
                t.kodekegiatan::VARCHAR,
                k.uraikegiatan::VARCHAR,
                t.kodesubkegiatan::VARCHAR,
                s.uraisubkegiatan::VARCHAR,
                t.pagu::NUMERIC,
                t.pagu_p::NUMERIC,
                t.target_kumulatif::NUMERIC,
                t.target_bulan_ini::NUMERIC,
                t.sisa_target::NUMERIC
            FROM target_agregasi t
            LEFT JOIN master.subkegiatan s ON s.tahun = t.tahun 
                AND s.kodeskpd = t.kodeskpd 
                AND s.kodebidang = t.kodebidang 
                AND s.kodeprogram = t.kodeprogram 
                AND s.kodekegiatan = t.kodekegiatan 
                AND s.kodesubkegiatan = t.kodesubkegiatan
            LEFT JOIN master.skpd s2 ON s2.tahun = t.tahun 
                AND s2.kodeskpd = t.kodeskpd
            LEFT JOIN master.bidang b ON b.tahun = t.tahun 
                AND b.kodebidang = t.kodebidang
            LEFT JOIN master.\"program\" p ON p.tahun = t.tahun 
                AND p.kodeskpd = t.kodeskpd 
                AND p.kodebidang = t.kodebidang 
                AND p.kodeprogram = t.kodeprogram
            LEFT JOIN master.kegiatan k ON k.tahun = t.tahun 
                AND k.kodeskpd = t.kodeskpd 
                AND k.kodebidang = t.kodebidang 
                AND k.kodeprogram = t.kodeprogram 
                AND k.kodekegiatan = t.kodekegiatan
            ORDER BY 
                t.tahun, 
                t.kodebidang, 
                t.kodeprogram, 
                t.kodekegiatan, 
                t.kodesubkegiatan;
        END;
        $$ LANGUAGE plpgsql;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP FUNCTION IF EXISTS transaksi.get_target_keu_kumulatif_bulan(INTEGER, VARCHAR, INTEGER);");
    }
};
