@extends('layouts.master')

@section('title', 'Edit Buku Tamu')

@section('content')

<h2>Edit Data Buku Tamu</h2>

<form action="/buku-tamu/{{ $bukuTamu->id }}" method="POST">

@csrf
@method('PUT')

<label>Nama Pengunjung</label>
<input type="text"
name="nama_pengunjung"
value="{{ old('nama_pengunjung', $bukuTamu->nama_pengunjung) }}">

@error('nama_pengunjung')
<div class="error">{{ $message }}</div>
@enderror


<label>Instansi Asal</label>
<input type="text"
name="instansi_asal"
value="{{ old('instansi_asal', $bukuTamu->instansi_asal) }}">

@error('instansi_asal')
<div class="error">{{ $message }}</div>
@enderror


<label>Tanggal Kunjungan</label>
<input type="date"
name="tanggal_kunjungan"
value="{{ old('tanggal_kunjungan', $bukuTamu->tanggal_kunjungan) }}">

@error('tanggal_kunjungan')
<div class="error">{{ $message }}</div>
@enderror


<label>Keperluan Kunjungan</label>
<textarea name="keperluan">{{ old('keperluan', $bukuTamu->keperluan) }}</textarea>

@error('keperluan')
<div class="error">{{ $message }}</div>
@enderror


<label>Nomor Kontak</label>
<input type="text"
name="nomor_kontak"
value="{{ old('nomor_kontak', $bukuTamu->nomor_kontak) }}">

@error('nomor_kontak')
<div class="error">{{ $message }}</div>
@enderror


<button type="submit">
Update Data
</button>

</form>

@endsection