@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<h3>Detail Mahasiswa</h3>

<p>
    <a href="{{ route('mahasiswa.index') }}">&laquo; Kembali ke daftar</a> |
    <a href="{{ route('krs.index', $mahasiswa->id) }}">Lihat KRS</a> |
    <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}">Edit Data</a>
</p>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr><th width="30%">NIM</th><td>{{ $mahasiswa->nim }}</td></tr>
    <tr><th>Nama</th><td>{{ $mahasiswa->nama }}</td></tr>
    <tr><th>Email</th><td>{{ $mahasiswa->email }}</td></tr>
    <tr><th>Jurusan</th><td>{{ $mahasiswa->jurusan->nama_jurusan ?? 'Belum Ditentukan' }}</td></tr>
    <tr><th>Alamat</th><td>{{ $mahasiswa->alamat ?? '-' }}</td></tr>
</table>

<h4>Profil Mahasiswa</h4>
@if ($mahasiswa->profil)
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr><th width="30%">Tempat Lahir</th><td>{{ $mahasiswa->profil->tempat_lahir }}</td></tr>
    <tr><th>Tanggal Lahir</th><td>{{ $mahasiswa->profil->tgl_lahir->format('d-m-Y') }}</td></tr>
    <tr><th>No. Telepon</th><td>{{ $mahasiswa->profil->no_telepon }}</td></tr>
    <tr><th>Nama Wali</th><td>{{ $mahasiswa->profil->nama_wali }}</td></tr>
</table>
@else
<p>Profil mahasiswa belum diisi.</p>
@endif

<h4>Mata Kuliah yang Diambil</h4>
@if ($mahasiswa->mataKuliah->isEmpty())
<p>Belum ada mata kuliah yang diambil.</p>
@else
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr bgcolor="#E2E8F0">
        <th>Kode</th>
        <th>Mata Kuliah</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Nilai</th>
    </tr>
    @foreach ($mahasiswa->mataKuliah as $mk)
    <tr>
        <td>{{ $mk->kode_mk }}</td>
        <td>{{ $mk->nama_mk }}</td>
        <td>{{ $mk->sks }}</td>
        <td>{{ $mk->semester }}</td>
        <td>{{ $mk->pivot->nilai_huruf ?? '-' }}</td>
    </tr>
    @endforeach
</table>
@endif
@endsection
