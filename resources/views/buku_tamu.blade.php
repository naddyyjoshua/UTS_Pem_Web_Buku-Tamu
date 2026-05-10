@extends('layouts.master')

@section('title', 'Buku Tamu')

@section('content')

<h1>Buku Tamu Kunjungan Industri</h1>

@if(session('success'))
<div class="success">
    {{ session('success') }}
</div>
@endif

<a href="/buku-tamu/create" class="btn-tambah">
    + Tambah Data
</a>

<table>

<tr>
    <th>Nama Pengunjung</th>
    <th>Instansi</th>
    <th>Tanggal</th>
    <th>Keperluan</th>
    <th>Nomor Kontak</th>
    <th>Aksi</th>
</tr>

@foreach($dataBukuTamu as $tamu)

<tr>

<td>{{ $tamu->nama_pengunjung }}</td>
<td>{{ $tamu->instansi_asal }}</td>
<td>{{ $tamu->tanggal_kunjungan }}</td>
<td>{{ $tamu->keperluan }}</td>
<td>{{ $tamu->nomor_kontak }}</td>

<td>

<a href="/buku-tamu/{{ $tamu->id }}/edit"
class="btn-edit">
Edit
</a>

<form action="/buku-tamu/{{ $tamu->id }}"
method="POST"
style="display:inline;"
onsubmit="return confirm('Yakin ingin menghapus data?')">

@csrf
@method('DELETE')

<button type="submit" class="btn-hapus">
Hapus
</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection