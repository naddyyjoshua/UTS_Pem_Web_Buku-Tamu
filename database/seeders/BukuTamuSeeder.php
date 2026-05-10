<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BukuTamu;

class BukuTamuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BukuTamu::create([
            'nama_pengunjung' => 'Sabhna Nadya Ahmad',
            'instansi_asal' => 'UIN Salatiga',
            'tanggal_kunjungan' => '2026-03-10',
            'keperluan' => 'Kunjungan Industri',
            'nomor_kontak' => '081234567890',
        ]);

        BukuTamu::create([
            'nama_pengunjung' => 'Choi Seungcheol',
            'instansi_asal' => 'PT Telkom Indonesia',
            'tanggal_kunjungan' => '2026-03-22',
            'keperluan' => 'Studi Lapangan',
            'nomor_kontak' => '082345678901',
        ]);

        BukuTamu::create([
            'nama_pengunjung' => 'Joshua Hong',
            'instansi_asal' => 'Universitas Diponegoro',
            'tanggal_kunjungan' => '2026-04-11',
            'keperluan' => 'Observasi Sistem',
            'nomor_kontak' => '083456789012',
        ]);

        BukuTamu::create([
            'nama_pengunjung' => 'Kim Mingyu',
            'instansi_asal' => 'Institut Teknologi Bandung',
            'tanggal_kunjungan' => '2026-04-16',
            'keperluan' => 'Studi Kampus',
            'nomor_kontak' => '084567890123',
        ]);

        BukuTamu::create([
            'nama_pengunjung' => 'Boo Seungkwan',
            'instansi_asal' => 'Universitas Airlangga',
            'tanggal_kunjungan' => '2026-04-24',
            'keperluan' => 'Kunjungan Akademik',
            'nomor_kontak' => '085678901234',
        ]);

        BukuTamu::create([
            'nama_pengunjung' => 'Kim Ryul',
            'instansi_asal' => 'SMA Negeri 1 Salatiga',
            'tanggal_kunjungan' => '2026-04-28',
            'keperluan' => 'Magang',
            'nomor_kontak' => '086789012345',
        ]);

        BukuTamu::create([
            'nama_pengunjung' => 'Jeon Wonwoo',
            'instansi_asal' => 'Universitas Gadjah Mada',
            'tanggal_kunjungan' => '2026-05-01',
            'keperluan' => 'Penelitian',
            'nomor_kontak' => '087890123456',
        ]);

        BukuTamu::create([
            'nama_pengunjung' => 'Ardian',
            'instansi_asal' => 'PT Astra International',
            'tanggal_kunjungan' => '2026-05-10',
            'keperluan' => 'Kunjungan Perusahaan',
            'nomor_kontak' => '088901234567',
        ]);

        BukuTamu::create([
            'nama_pengunjung' => 'Karina Ningning',
            'instansi_asal' => 'Universitas Negeri Yogyakarta',
            'tanggal_kunjungan' => '2026-05-15',
            'keperluan' => 'Studi Industri',
            'nomor_kontak' => '089012345678',
        ]);

        BukuTamu::create([
            'nama_pengunjung' => 'Yastica Faiza',
            'instansi_asal' => 'Universitas Indonesia',
            'tanggal_kunjungan' => '2026-05-20',
            'keperluan' => 'Benchmarking Sistem',
            'nomor_kontak' => '081122334455',
        ]);
    }
}