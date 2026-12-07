<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku - Anggota Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9; padding: 40px 20px; margin: 0; color: #333; }
        .card { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        h1 { color: #059669; margin-top: 0; font-size: 24px; border-bottom: 2px solid #d1fae5; padding-bottom: 10px; }
        p { color: #475569; line-height: 1.6; }
        .badge { background: #059669; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .catalog-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 20px; }
        .book-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; background: #fafafa; }
        .book-title { font-weight: bold; font-size: 15px; color: #1e293b; margin-bottom: 6px; }
        .book-author { font-size: 13px; color: #64748b; margin-bottom: 12px; }
        .btn-pinjam-aksi { display: inline-block; background: #059669; color: white; padding: 6px 12px; border-radius: 4px; font-size: 13px; text-decoration: none; font-weight: 600; }
        .btn-kembali { display: inline-block; margin-top: 25px; background: #1e293b; color: white; padding: 9px 18px; text-decoration: none; border-radius: 6px; font-size: 14px; }
        .btn-kembali:hover { background: #0f172a; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Katalog Peminjaman Koleksi Buku <span class="badge">Role: Anggota</span></h1>
        <p>Halo <b>{{ Auth::user()->name }}</b>! Silakan pilih judul buku yang ingin Anda pinjam untuk kegiatan perkuliahan dan riset.</p>

        <div class="catalog-grid">
            <div class="book-card">
                <div class="book-title">Pemrograman Web Modern dengan Laravel</div>
                <div class="book-author">Septa, S.Kom., M.Kom.</div>
                <a href="#" class="btn-pinjam-aksi" onclick="alert('Permintaan peminjaman buku berhasil diajukan!'); return false;">+ Pinjam Buku</a>
            </div>
            <div class="book-card">
                <div class="book-title">Arsitektur Sistem Basis Data Lanjut</div>
                <div class="book-author">Dr. Budi Santoso, M.Kom.</div>
                <a href="#" class="btn-pinjam-aksi" onclick="alert('Permintaan peminjaman buku berhasil diajukan!'); return false;">+ Pinjam Buku</a>
            </div>
            <div class="book-card">
                <div class="book-title">Dasar-Dasar Kriptografi & Keamanan Jaringan</div>
                <div class="book-author">Rina Wijaya, S.Kom., M.T.</div>
                <a href="#" class="btn-pinjam-aksi" onclick="alert('Permintaan peminjaman buku berhasil diajukan!'); return false;">+ Pinjam Buku</a>
            </div>
        </div>

        <a href="{{ url('/perpus/dashboard') }}" class="btn-kembali">&laquo; Kembali ke Dashboard</a>
    </div>
</body>
</html>
