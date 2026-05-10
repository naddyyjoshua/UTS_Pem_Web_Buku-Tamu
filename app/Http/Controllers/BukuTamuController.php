<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BukuTamu;

class BukuTamuController extends Controller
{
    // READ
    public function index()
    {
        $bukuTamu = BukuTamu::all();

        return view('buku_tamu', [
            'dataBukuTamu' => $bukuTamu
        ]);
    }

    // FORM CREATE
    public function create()
    {
        return view('tambah_buku_tamu');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_pengunjung' => 'required',
            'instansi_asal' => 'required',
            'tanggal_kunjungan' => 'required',
            'keperluan' => 'required',
            'nomor_kontak' => 'required|numeric',
        ], [
            'nama_pengunjung.required' => 'Nama pengunjung wajib diisi',
            'instansi_asal.required' => 'Instansi wajib diisi',
            'tanggal_kunjungan.required' => 'Tanggal wajib diisi',
            'keperluan.required' => 'Keperluan wajib diisi',
            'nomor_kontak.required' => 'Nomor kontak wajib diisi',
            'nomor_kontak.numeric' => 'Nomor kontak harus angka',
        ]);

        BukuTamu::create($validatedData);

        return redirect('/buku-tamu')
        ->with('success', 'Data berhasil ditambahkan!');
    }

    // FORM EDIT
    public function edit($id)
    {
        $bukuTamu = BukuTamu::findOrFail($id);

        return view('edit_buku_tamu', [
            'bukuTamu' => $bukuTamu
        ]);
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $bukuTamu = BukuTamu::findOrFail($id);

        $validatedData = $request->validate([
            'nama_pengunjung' => 'required',
            'instansi_asal' => 'required',
            'tanggal_kunjungan' => 'required',
            'keperluan' => 'required',
            'nomor_kontak' => 'required|numeric',
        ]);

        $bukuTamu->update($validatedData);

        return redirect('/buku-tamu')
        ->with('success', 'Data berhasil diupdate!');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $bukuTamu = BukuTamu::findOrFail($id);

        $bukuTamu->delete();

        return redirect('/buku-tamu')
        ->with('success', 'Data berhasil dihapus!');
    }
}