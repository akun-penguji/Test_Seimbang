<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$sql = "
DROP FUNCTION IF EXISTS transaksi.f_target_keu_skpd(INTEGER, VARCHAR, INTEGER);

CREATE OR REPLACE FUNCTION transaksi.f_target_keu_skpd(
    p_tahun INTEGER DEFAULT EXTRACT(YEAR FROM CURRENT_DATE)::INTEGER,
    p_kodeskpd VARCHAR DEFAULT NULL,
    p_bulan INTEGER DEFAULT EXTRACT(MONTH FROM CURRENT_DATE)::INTEGER
)
RETURNS TABLE(
    tahun INTEGER,
    kodeskpd VARCHAR,
    uraiskpd VARCHAR,
    targetkeu NUMERIC
) AS $$
BEGIN
    RETURN QUERY
    WITH detail AS (
        SELECT 
            pr.tahun,
            pr.kodeskpd,
            pr.kodebidang,
            pr.kodeprogram,
            pr.kodekegiatan,
            pr.kodesubkegiatan,
            pr.kodepekerjaan,
            pr.pagu,
            pr.targetkeu_1,
            pr.targetkeu_2,
            pr.targetkeu_3,
            pr.targetkeu_4,
            pr.targetkeu_5,
            pr.targetkeu_6,
            pr.targetkeu_7,
            pr.targetkeu_8,
            pr.targetkeu_9,
            pr.targetkeu_10,
            pr.targetkeu_11,
            pr.targetkeu_12,
            CASE p_bulan
                WHEN 1 THEN pr.targetkeu_1
                WHEN 2 THEN pr.targetkeu_1 + pr.targetkeu_2
                WHEN 3 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3
                WHEN 4 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3 + pr.targetkeu_4
                WHEN 5 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3 + pr.targetkeu_4 + pr.targetkeu_5
                WHEN 6 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3 + pr.targetkeu_4 + pr.targetkeu_5 + pr.targetkeu_6
                WHEN 7 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3 + pr.targetkeu_4 + pr.targetkeu_5 + pr.targetkeu_6 + pr.targetkeu_7
                WHEN 8 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3 + pr.targetkeu_4 + pr.targetkeu_5 + pr.targetkeu_6 + pr.targetkeu_7 + pr.targetkeu_8
                WHEN 9 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3 + pr.targetkeu_4 + pr.targetkeu_5 + pr.targetkeu_6 + pr.targetkeu_7 + pr.targetkeu_8 + pr.targetkeu_9
                WHEN 10 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3 + pr.targetkeu_4 + pr.targetkeu_5 + pr.targetkeu_6 + pr.targetkeu_7 + pr.targetkeu_8 + pr.targetkeu_9 + pr.targetkeu_10
                WHEN 11 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3 + pr.targetkeu_4 + pr.targetkeu_5 + pr.targetkeu_6 + pr.targetkeu_7 + pr.targetkeu_8 + pr.targetkeu_9 + pr.targetkeu_10 + pr.targetkeu_11
                WHEN 12 THEN pr.targetkeu_1 + pr.targetkeu_2 + pr.targetkeu_3 + pr.targetkeu_4 + pr.targetkeu_5 + pr.targetkeu_6 + pr.targetkeu_7 + pr.targetkeu_8 + pr.targetkeu_9 + pr.targetkeu_10 + pr.targetkeu_11 + pr.targetkeu_12
                ELSE 0
            END AS targetkeu
        FROM transaksi.pekerjaan_realisasi pr
        WHERE pr.tahun = p_tahun
            AND (p_kodeskpd IS NULL OR pr.kodeskpd = p_kodeskpd)
    )
    SELECT 
        d.tahun::INTEGER,
        d.kodeskpd::VARCHAR,
        s.uraiskpd::VARCHAR,
        SUM(d.targetkeu)::NUMERIC AS targetkeu
    FROM detail d
    LEFT JOIN master.skpd s ON s.tahun = d.tahun AND s.kodeskpd = d.kodeskpd
    GROUP BY d.tahun, d.kodeskpd, s.uraiskpd
    ORDER BY d.tahun, d.kodeskpd;
END;
$$ LANGUAGE plpgsql;
";
DB::unprepared($sql);
echo "Function created successfully!";
