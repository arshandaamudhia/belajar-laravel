<?php

namespace App\Models;

class Laboratorium
{
    // Kumpulan data inventaris laboratorium
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB-01',
            'nama_lab' => 'Laboratorium Komputasi Dasar & Pemrograman',
            'penanggung_jawab' => 'Fajar Ramadhan, M.Kom.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => '35 Unit PC Core i7 13th Gen (RAM 16GB, SSD 512GB), Smart TV 65 Inch, Proyektor Laser, Gigabit LAN, AC 2 PK (2 Unit)'
        ],
        [
            'kode_lab' => 'LAB-02',
            'nama_lab' => 'Laboratorium Jaringan & Keamanan Siber',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 30,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '30 Unit PC Core i5 12th Gen, 4 Rak Cisco Router & Switch Catalyst, Mikrotik Routerboard, Crimping Tools Kit, AC 2 PK (2 Unit)'
        ],
        [
            'kode_lab' => 'LAB-03',
            'nama_lab' => 'Laboratorium Rekayasa Perangkat Lunak & Basis Data',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Tersedia',
            'fasilitas' => '40 Unit PC Core i7 13th Gen (RAM 32GB, SSD NVMe 1TB), Dedicated Database Server, Proyektor Full HD, Sound System, AC 2 PK (2 Unit)'
        ],
        [
            'kode_lab' => 'LAB-04',
            'nama_lab' => 'Laboratorium Multimedia & Game Development',
            'penanggung_jawab' => 'Ahmad Fauzi, M.Ds.',
            'kapasitas_pc' => 28,
            'status' => 'Tersedia',
            'fasilitas' => '28 Unit PC Workstation Ryzen 7 (RTX 4070 12GB), Pen Tablet Wacom Intuos Pro, VR Headset Meta Quest 3, Soundproof Acoustic Foam Studio, AC 2.5 PK'
        ],
        [
            'kode_lab' => 'LAB-05',
            'nama_lab' => 'Laboratorium Kecerdasan Buatan & Robotika',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '25 Unit PC Deep Learning (GPU Dual RTX 3090), 3D Printer Bambu Lab P1S, Starter Kit Raspberry Pi 5 & Arduino Nano, Toolkit Solder Digital, AC 2.5 PK'
        ],
    ];

    // Method 1: Mengembalikan seluruh data laboratorium
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mengembalikan satu data laboratorium spesifik berdasarkan kode (case-insensitive)
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Mengembalikan daftar lab berdasarkan statusnya
    public static function filterBerdasarkanStatus($status)
    {
        $statusNormalized = strtolower(trim($status));
        $hasil = [];

        foreach (self::$daftar_lab as $lab) {
            $labStatus = strtolower($lab['status']);

            // Fleksibel: mendukung kata 'tersedia', 'maintenance', atau 'sedang maintenance'
            if ($statusNormalized === 'tersedia' && $labStatus === 'tersedia') {
                $hasil[] = $lab;
            } elseif (($statusNormalized === 'maintenance' || $statusNormalized === 'sedang maintenance') && $labStatus === 'sedang maintenance') {
                $hasil[] = $lab;
            } elseif ($labStatus === $statusNormalized) {
                $hasil[] = $lab;
            }
        }

        return $hasil;
    }
}
