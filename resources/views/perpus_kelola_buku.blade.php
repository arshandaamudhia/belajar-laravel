<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Koleksi Buku - Pustakawan</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9; padding: 40px 20px; margin: 0; color: #333; }
        .card { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        h1 { color: #d97706; margin-top: 0; font-size: 24px; border-bottom: 2px solid #fef3c7; padding-bottom: 10px; }
        p { color: #475569; line-height: 1.6; }
        .badge { background: #d97706; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #1e293b; color: white; }
        .btn-kembali { display: inline-block; margin-top: 25px; background: #1e293b; color: white; padding: 9px 18px; text-decoration: none; border-radius: 6px; font-size: 14px; }
        .btn-kembali:hover { background: #0f172a; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Panel Manajemen & Inventaris Buku <span class="badge">Role: Pustakawan</span></h1>
        <p>Halo <b>{{ Auth::user()->name }}</b>! Sebagai Pustakawan, Anda memiliki hak penuh untuk menambah, menyunting, dan menghapus inventaris buku perpustakaan.</p>

        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok Tersedia</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><b>BK-001</b></td>
                    <td>Pemrograman Web Modern dengan Laravel</td>
                    <td>Septa, M.Kom.</td>
                    <td>15 Eksemplar</td>
                    <td><span style="color:#059669; font-weight:bold;">Tersedia</span></td>
                </tr>
                <tr>
                    <td><b>BK-002</b></td>
                    <td>Arsitektur Sistem Basis Data Lanjut</td>
                    <td>Dr. Budi Santoso</td>
                    <td>8 Eksemplar</td>
                    <td><span style="color:#059669; font-weight:bold;">Tersedia</span></td>
                </tr>
                <tr>
                    <td><b>BK-003</b></td>
                    <td>Dasar-Dasar Kriptografi & Keamanan Jaringan</td>
                    <td>Rina Wijaya, M.T.</td>
                    <td>5 Eksemplar</td>
                    <td><span style="color:#d97706; font-weight:bold;">Terbatas</span></td>
                </tr>
            </tbody>
        </table>

        <a href="{{ url('/perpus/dashboard') }}" class="btn-kembali">&laquo; Kembali ke Dashboard</a>
    </div>
</body>
</html>
