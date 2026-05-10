@extends('layouts.master')

@section('title', 'Tambah Buku Tamu')

@section('content')

<h2>Tambah Data Buku Tamu</h2>

<form action="/buku-tamu" method="POST">

@csrf

<label>Nama Pengunjung</label>
<input type="text"
name="nama_pengunjung"
value="{{ old('nama_pengunjung') }}">

@error('nama_pengunjung')
<div class="error">{{ $message }}</div>
@enderror


<label>Instansi Asal</label>
<input type="text"
name="instansi_asal"
value="{{ old('instansi_asal') }}">

@error('instansi_asal')
<div class="error">{{ $message }}</div>
@enderror


<label>Tanggal Kunjungan</label>
<input type="date"
name="tanggal_kunjungan"
value="{{ old('tanggal_kunjungan') }}">

@error('tanggal_kunjungan')
<div class="error">{{ $message }}</div>
@enderror


<label>Keperluan Kunjungan</label>
<textarea name="keperluan">{{ old('keperluan') }}</textarea>

@error('keperluan')
<div class="error">{{ $message }}</div>
@enderror


<label>Nomor Kontak</label>
<input type="text"
name="nomor_kontak"
value="{{ old('nomor_kontak') }}">

@error('nomor_kontak')
<div class="error">{{ $message }}</div>
@enderror


<button type="submit">
Simpan Data
</button>

</form>

@endsection