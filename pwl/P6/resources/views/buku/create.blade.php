@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<h3>Form Tambah Buku</h3>
<form action="{{ route('buku.store') }}" method="POST">
    @csrf
    <p>
        <label for="judul">Judul</label><br>
        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required>
        @error('judul') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="pengarang">Pengarang</label><br>
        <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang') }}" required>
        @error('pengarang') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="penerbit">Penerbit</label><br>
        <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}" required>
        @error('penerbit') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="tahun_terbit">Tahun Terbit</label><br>
        <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" required>
        @error('tahun_terbit') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="stok">Stok</label><br>
        <input type="number" id="stok" name="stok" value="{{ old('stok', 0) }}" min="0" required>
        @error('stok') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <button type="submit">Simpan</button>
    <a href="{{ route('buku.index') }}">Batal</a>
</form>
@endsection
