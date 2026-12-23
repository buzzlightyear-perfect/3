@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
<h3>Data Mahasiswa Terdaftar</h3>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr bgcolor="#E2E8F0">
        <th>No</th>
        <th>NIM</th>
        <th>Nama Lengkap</th>
        <th>Email</th>
        <th>Program Studi</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>
    @forelse ($daftar_mhs as $mhs)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $mhs->nim }}</td>
        <td>{{ $mhs->nama }}</td>
        <td>{{ $mhs->email }}</td>
        <td>{{ $mhs->jurusan->nama_jurusan ?? 'Belum Ditentukan' }}</td>
        <td>{{ $mhs->alamat }}</td>
        <td>
            <a href="{{ route('mahasiswa.show', $mhs->id) }}">Detail</a> |
            <a href="{{ route('krs.index', $mhs->id) }}">KRS</a> |
            <a href="{{ route('mahasiswa.edit', $mhs->id) }}">Edit</a> |
            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="7" align="center">Tidak ada data mahasiswa.</td>
    </tr>
    @endforelse
</table>

@endsection
