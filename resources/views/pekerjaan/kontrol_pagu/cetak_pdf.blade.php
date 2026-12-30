<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kontrol Penggunaan Pagu</title>
    <style>
        @page { size: landscape; margin: 10mm; }
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 11px; 
            background-color: #fff;
            color: #000;
        }
        .header-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .header-info {
            text-align: right;
            font-size: 11px;
            margin-bottom: 10px;
            color: #555;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px;
        }
        th, td { 
            border: 1px solid #aaa; 
            padding: 6px 4px; 
            vertical-align: middle;
        }
        th { 
            background-color: #f0f0f0; 
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .level-1 { background-color: #e8eaf6 !important; font-weight: bold; }
        .level-2 { background-color: #f3e5f5 !important; }
        .level-3 { background-color: #e1f5fe !important; }
        .level-4 { background-color: #e8f5e9 !important; }
        
        /* Ensures colors are printed */
        * { 
            -webkit-print-color-adjust: exact !important; 
            print-color-adjust: exact !important; 
        }
        
        .text-danger { color: #dc3545 !important; }
        .text-success { color: #198754 !important; }
        .fw-bold { font-weight: bold !important; }

        @media print {
            .btn-print, .hide-on-print { display: none !important; }
        }
        .btn-print {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 10px;
            background-color: #0d6efd;
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body onload="window.print()">

    <button onclick="window.print()" class="btn-print hide-on-print">Cetak Sekarang</button>

    <div style="text-align: center; border-bottom: 3px solid #000; padding-bottom: 15px; margin-bottom: 20px;">
        <h1 style="margin: 0; font-size: 18px; text-transform: uppercase;">Data Kontrol Penggunaan Pagu Tahun {{ $tahun }}</h1>
        <h2 style="margin: 5px 0 0 0; font-size: 16px; font-weight: bold;">Seimbang Bangga</h2>
        <h3 style="margin: 5px 0 0 0; font-size: 14px; font-weight: normal;">Bagian Administrasi Pembangunan, Sekretariat Daerah Kabupaten Bojonegoro.</h3>
    </div>

    @if($last_update)
        <div class="header-info">Terakhir Diperbarui: {{ $last_update }}</div>
    @endif

    <div style="margin-bottom: 20px; font-size: 12px; font-weight: bold;">
        <table style="border: none; width: auto; margin-bottom: 0;">
            <tr><td style="border: none; padding: 2px 5px 2px 0; width: 100px;">SKPD</td><td style="border: none; padding: 2px 5px;">: {{ $nama_skpd }}</td></tr>
            <tr><td style="border: none; padding: 2px 5px 2px 0;">Program</td><td style="border: none; padding: 2px 5px;">: {{ $nama_program }}</td></tr>
            <tr><td style="border: none; padding: 2px 5px 2px 0;">Kegiatan</td><td style="border: none; padding: 2px 5px;">: {{ $nama_kegiatan }}</td></tr>
            <tr><td style="border: none; padding: 2px 5px 2px 0;">Sub Kegiatan</td><td style="border: none; padding: 2px 5px;">: {{ $nama_subkegiatan }}</td></tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="8%">No</th>
                <th width="15%">Kode</th>
                <th width="37%">Uraian</th>
                <th width="10%">Total Paket</th>
                <th width="10%">Pagu (Rp)</th>
                <th width="10%">Pagu Digunakan (Rp)</th>
                <th width="10%">Sisa Pagu (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($result as $skpd)
                <tr class="level-1">
                    <td class="text-center">{{ $skpd['nomor'] }}</td>
                    <td>{{ $skpd['kode'] }}</td>
                    <td>{{ $skpd['uraian'] }}</td>
                    <td class="text-center">{{ $skpd['jumlahpaket'] }}</td>
                    <td class="text-right">{{ number_format($skpd['pagu'], 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($skpd['pagupaket'], 2, ',', '.') }}</td>
                    <td class="text-right fw-bold {{ $skpd['sisa'] == 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($skpd['sisa'], 2, ',', '.') }}
                    </td>
                </tr>
                @foreach($skpd['children'] ?? [] as $program)
                    <tr class="level-2">
                        <td class="text-center" style="padding-left: 10px;">{{ $program['nomor'] }}</td>
                        <td style="padding-left: 10px;">{{ $program['kode'] }}</td>
                        <td style="padding-left: 10px;">{{ $program['uraian'] }}</td>
                        <td class="text-center">{{ $program['jumlahpaket'] }}</td>
                        <td class="text-right">{{ number_format($program['pagu'], 2, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($program['pagupaket'], 2, ',', '.') }}</td>
                        <td class="text-right fw-bold {{ $program['sisa'] == 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($program['sisa'], 2, ',', '.') }}
                        </td>
                    </tr>
                    @foreach($program['children'] ?? [] as $kegiatan)
                        <tr class="level-3">
                            <td class="text-center" style="padding-left: 20px;">{{ $kegiatan['nomor'] }}</td>
                            <td style="padding-left: 20px;">{{ $kegiatan['kode'] }}</td>
                            <td style="padding-left: 20px;">{{ $kegiatan['uraian'] }}</td>
                            <td class="text-center">{{ $kegiatan['jumlahpaket'] }}</td>
                            <td class="text-right">{{ number_format($kegiatan['pagu'], 2, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($kegiatan['pagupaket'], 2, ',', '.') }}</td>
                            <td class="text-right fw-bold {{ $kegiatan['sisa'] == 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($kegiatan['sisa'], 2, ',', '.') }}
                            </td>
                        </tr>
                        @foreach($kegiatan['children'] ?? [] as $sub)
                            <tr class="level-4">
                                <td class="text-center" style="padding-left: 30px;">{{ $sub['nomor'] }}</td>
                                <td style="padding-left: 30px;">{{ $sub['kode'] }}</td>
                                <td style="padding-left: 30px;">{{ $sub['uraian'] }}</td>
                                <td class="text-center">{{ $sub['jumlahpaket'] }}</td>
                                <td class="text-right">{{ number_format($sub['pagu'], 2, ',', '.') }}</td>
                                <td class="text-right">{{ number_format($sub['pagupaket'], 2, ',', '.') }}</td>
                                <td class="text-right fw-bold {{ $sub['sisa'] == 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($sub['sisa'], 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                @endforeach
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
