<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul_halaman }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px 20px;
            color: #333;
        }
        .card {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        h2 {
            color: #1e293b;
            margin-top: 0;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 15px;
            font-size: 22px;
        }
        .row {
            display: flex;
            margin-bottom: 14px;
            line-height: 1.6;
            font-size: 15px;
        }
        .label {
            font-weight: 600;
            width: 170px;
            color: #64748b;
            flex-shrink: 0;
        }
        .value {
            color: #1e293b;
            flex-grow: 1;
        }
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 600;
        }
        .badge-tersedia {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .badge-maintenance {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .fasilitas-box {
            background: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-top: 20px;
            line-height: 1.6;
        }
        .fasilitas-title {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            display: block;
        }
        .fasilitas-content {
            color: #475569;
            font-size: 14px;
        }
        .actions {
            margin-top: 25px;
            display: flex;
            gap: 12px;
        }
        .btn-kembali {
            display: inline-block;
            background: #1e293b;
            color: #ffffff;
            padding: 9px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s ease;
        }
        .btn-kembali:hover {
            background: #0f172a;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Rincian Spesifikasi Laboratorium</h2>

        <div class="row">
            <span class="label">Kode Laboratorium</span>
            <span class="value"><b>{{ $lab['kode_lab'] }}</b></span>
        </div>

        <div class="row">
            <span class="label">Nama Laboratorium</span>
            <span class="value">{{ $lab['nama_lab'] }}</span>
        </div>

        <div class="row">
            <span class="label">Penanggung Jawab</span>
            <span class="value">{{ $lab['penanggung_jawab'] }}</span>
        </div>

        <div class="row">
            <span class="label">Kapasitas PC</span>
            <span class="value"><b>{{ $lab['kapasitas_pc'] }}</b> Unit Komputer</span>
        </div>

        <div class="row">
            <span class="label">Status Kesiapan</span>
            <span class="value">
                @if ($lab['status'] === 'Tersedia')
                    <span class="badge badge-tersedia">Tersedia untuk Praktikum</span>
                @else
                    <span class="badge badge-maintenance">Sedang Dalam Perawatan (Maintenance)</span>
                @endif
            </span>
        </div>

        <div class="fasilitas-box">
            <span class="fasilitas-title">Daftar Fasilitas & Peralatan Pendukung:</span>
            <div class="fasilitas-content">
                {{ $lab['fasilitas'] }}
            </div>
        </div>

        <div class="actions">
            <a href="{{ url('/laboratorium') }}" class="btn-kembali">&laquo; Kembali ke Direktori Laboratorium</a>
        </div>
    </div>
</body>
</html>
