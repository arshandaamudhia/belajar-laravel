<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Fungsi 1: Menampilkan halaman utama daftar seluruh laboratorium
    public function index()
    {
        // 1. Mengambil seluruh data laboratorium dari Model
        $daftar_lab = Laboratorium::ambilSemuaLab();

        // 2. Menghitung akumulasi total unit PC laboratorium
        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        // 3. Mengirimkan data ke View 'lab_index.blade.php'
        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $total_pc,
            'status_aktif'  => 'semua'
        ]);
    }

    // Fungsi 2: Menampilkan rincian informasi satu laboratorium
    public function detail($kode)
    {
        // 1. Mencari data laboratorium berdasarkan kode yang dikirim dari URL
        $lab = Laboratorium::cariKodeLab($kode);

        // 2. Jika kode lab tidak ditemukan, tampilkan error 404
        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode ' . $kode . ' tidak ditemukan.');
        }

        // 3. Mengirimkan data ke View 'lab_detail.blade.php'
        return view('lab_detail', [
            'judul_halaman' => 'Detail ' . $lab['nama_lab'],
            'lab'           => $lab
        ]);
    }

    // Fungsi 3: Memfilter daftar laboratorium berdasarkan status dari parameter URL
    public function statusLab($status = 'Tersedia')
    {
        // 1. Ambil data laboratorium yang sudah difilter dari Model
        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status);

        // 2. Hitung akumulasi total unit PC untuk lab yang lolos filter
        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        // 3. Mengembalikan data ke View 'lab_index.blade.php'
        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium - Status: ' . ucfirst($status),
            'daftar_lab'    => $daftar_lab,
            'total_pc'      => $total_pc,
            'status_aktif'  => strtolower($status)
        ]);
    }
}
