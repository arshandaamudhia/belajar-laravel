<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Perpustakaan</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9; padding: 40px 20px; color: #333; margin: 0; }
        .box { max-width: 700px; margin: auto; background: white; padding: 32px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        h2 { margin-top: 0; color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; font-size: 24px; }
        .profile-info { margin: 20px 0; line-height: 1.8; font-size: 15px; }
        .badge { display: inline-block; padding: 5px 12px; border-radius: 20px; color: white; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .bg-pustakawan { background: #d97706; }
        .bg-anggota { background: #059669; }
        .nav-box { margin-top: 25px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; }
        .nav-title { margin-top: 0; margin-bottom: 14px; font-size: 15px; color: #475569; font-weight: 600; }
        .button-group { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 10px 18px; color: white; text-decoration: none; border-radius: 6px; font-size: 14px; font-weight: 600; transition: all 0.2s; }
        .btn-kelola { background: #d97706; }
        .btn-kelola:hover { background: #b45309; }
        .btn-pinjam { background: #059669; }
        .btn-pinjam:hover { background: #047857; }
        .btn-logout { background: #ef4444; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 600; margin-top: 25px; font-size: 14px; transition: background 0.2s; }
        .btn-logout:hover { background: #dc2626; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Dashboard Portal E-Perpustakaan</h2>
        
        <div class="profile-info">
            Selamat Datang, <b>{{ Auth::user()->name }}</b>!<br>
            Email Terdaftar: <b>{{ Auth::user()->email }}</b><br>
            Hak Akses (Role): 
            @if (Auth::user()->role === 'pustakawan')
                <span class="badge bg-pustakawan">Pustakawan (Administrator)</span>
            @else
                <span class="badge bg-anggota">Anggota (Pemustaka)</span>
            @endif
        </div>

        <div class="nav-box">
            <div class="nav-title">Menu Navigasi Hak Akses (Otorisasi Role):</div>
            <div class="button-group">
                <a href="{{ url('/perpus/kelola-buku') }}" class="btn btn-kelola">
                    📚 Halaman Kelola Buku (Khusus Pustakawan)
                </a>
                <a href="{{ url('/perpus/pinjam-buku') }}" class="btn btn-pinjam">
                    📖 Halaman Pinjam Buku (Khusus Anggota)
                </a>
            </div>
        </div>

        <form method="POST" action="{{ url('/perpus/logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Keluar (Logout)</button>
        </form>
    </div>
</body>
</html>
