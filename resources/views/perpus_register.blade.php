<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun E-Perpustakaan</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card { background: #ffffff; width: 100%; max-width: 420px; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1e293b; font-size: 22px; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; }
        label { display: block; margin-top: 14px; font-weight: 600; font-size: 14px; color: #334155; }
        input, select { width: 100%; padding: 10px 12px; margin-top: 6px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
        button { width: 100%; margin-top: 22px; padding: 11px; background: #059669; color: white; border: none; border-radius: 6px; font-weight: 600; font-size: 15px; cursor: pointer; transition: background 0.2s; }
        button:hover { background: #047857; }
        .error-box { background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 12px; border-radius: 6px; font-size: 13px; margin-bottom: 15px; }
        .link { text-align: center; margin-top: 18px; font-size: 14px; color: #64748b; }
        .link a { color: #2563eb; text-decoration: none; font-weight: 600; }
        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Registrasi Anggota & Pustakawan</h2>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ url('/perpus/register') }}">
            @csrf
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>

            <label>Alamat Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@perpus.ac.id" required>

            <label>Password (Min. 6 Karakter)</label>
            <input type="password" name="password" placeholder="Masukkan password rahasia" required>

            <label>Pilih Role Pengguna</label>
            <select name="role" required>
                <option value="anggota">Anggota (Mahasiswa / Pemustaka)</option>
                <option value="pustakawan">Pustakawan (Pengelola Perpustakaan)</option>
            </select>

            <button type="submit">Daftar Akun E-Perpustakaan</button>
        </form>

        <div class="link">
            Sudah terdaftar? <a href="{{ url('/perpus/login') }}">Login di sini</a>
        </div>
    </div>
</body>
</html>
