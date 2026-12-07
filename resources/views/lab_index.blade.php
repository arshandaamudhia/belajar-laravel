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
            padding: 30px 20px;
            color: #333;
        }
        .container {
            max-width: 1050px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }
        .header {
            border-bottom: 3px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        h1 {
            color: #1e293b;
            margin: 0 0 8px 0;
            font-size: 26px;
        }
        .subtitle {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }
        .nav-filter {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .btn-filter {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            transition: all 0.2s ease;
        }
        .btn-filter:hover {
            background-color: #e2e8f0;
            color: #0f172a;
        }
        .btn-filter.active {
            background-color: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
        }
        .info-box {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 14px 18px;
            margin-bottom: 25px;
            border-radius: 6px;
            font-size: 15px;
            color: #1e40af;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }
        th {
            background-color: #1e293b;
            color: #f8fafc;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        tr:hover {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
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
        .btn-detail {
            background-color: #2563eb;
            color: #ffffff;
            padding: 7px 14px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
            transition: background-color 0.2s ease;
        }
        .btn-detail:hover {
            background-color: #1d4ed8;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sistem Direktori & Inventaris Laboratorium Komputer</h1>
            <p class="subtitle">Program Studi Teknik Informatika - Fakultas Ilmu Komputer</p>
        </div>

        <!-- Menu Navigasi Filter Status -->
        <div class="nav-filter">
            <a href="{{ url('/laboratorium') }}" class="btn-filter {{ $status_aktif === 'semua' ? 'active' : '' }}">Semua Lab</a>
            <a href="{{ url('/laboratorium/status/Tersedia') }}" class="btn-filter {{ $status_aktif === 'tersedia' ? 'active' : '' }}">Tersedia</a>
            <a href="{{ url('/laboratorium/status/Maintenance') }}" class="btn-filter {{ in_array($status_aktif, ['maintenance', 'sedang maintenance']) ? 'active' : '' }}">Sedang Maintenance</a>
        </div>

        <!-- Info Box Akumulasi PC & Jumlah Lab -->
        <div class="info-box">
            Menampilkan <b>{{ count($daftar_lab) }} Laboratorium</b> dengan akumulasi total kapasitas <b>{{ $total_pc }} Unit PC</b> praktikum.
        </div>

        <!-- Tabel Daftar Laboratorium -->
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 100px;">Kode Lab</th>
                    <th>Nama Laboratorium</th>
                    <th>Penanggung Jawab</th>
                    <th style="width: 130px;">Kapasitas PC</th>
                    <th style="width: 160px;">Status</th>
                    <th style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar_lab as $lab)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><b>{{ $lab['kode_lab'] }}</b></td>
                        <td>{{ $lab['nama_lab'] }}</td>
                        <td>{{ $lab['penanggung_jawab'] }}</td>
                        <td><b>{{ $lab['kapasitas_pc'] }}</b> Unit</td>
                        <td>
                            @if ($lab['status'] === 'Tersedia')
                                <span class="badge badge-tersedia">Tersedia</span>
                            @else
                                <span class="badge badge-maintenance">Sedang Maintenance</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn-detail">Lihat Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            Tidak ada data laboratorium untuk kategori status ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
