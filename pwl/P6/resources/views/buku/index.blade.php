@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<h3>Data Buku Perpustakaan</h3>
<a href="{{ route('buku.create') }}">+ Tambah Buku</a>
<form action="{{ route('buku.index') }}" method="GET" style="margin: 10px 0;">
    <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari judul buku...">
    <button type="submit">Cari</button>
    @if ($keyword)
        <a href="{{ route('buku.index') }}">Reset</a>
    @endif
</form>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr bgcolor="#E2E8F0">
        <th>No</th>
        <th>Judul</th>
        <th>Pengarang</th>
        <th>Penerbit</th>
        <th>Tahun Terbit</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    @forelse ($daftar_buku as $index => $buku)
    <tr>
        <td>{{ $daftar_buku->firstItem() + $index }}</td>
        <td>{{ $buku->judul }}</td>
        <td>{{ $buku->pengarang }}</td>
        <td>{{ $buku->penerbit }}</td>
        <td>{{ $buku->tahun_terbit }}</td>
        <td>{{ $buku->stok }}</td>
        <td>
            <a href="{{ route('buku.edit', $buku->id) }}">Edit</a> |
            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="7" align="center">Tidak ada data buku.</td>
    </tr>
    @endforelse
</table>

{{ $daftar_buku->links() }}
@endsection
