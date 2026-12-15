@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
<h3>Form Tambah Mahasiswa</h3>
<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    <p>
        <label for="nim">NIM</label><br>
        <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required>
        @error('nim') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="nama">Nama Lengkap</label><br>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
        @error('nama') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="jurusan">Program Studi</label><br>
        <select id="jurusan" name="jurusan" required>
            <option value="">-- Pilih Program Studi --</option>
            <option value="Informatika" {{ old('jurusan') == 'Informatika' ? 'selected' : '' }}>Informatika</option>
            <option value="Sistem Informasi" {{ old('jurusan') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
            <option value="Teknik Elektro" {{ old('jurusan') == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro</option>
        </select>
        @error('jurusan') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="alamat">Alamat</label><br>
        <textarea id="alamat" name="alamat" rows="3">{{ old('alamat') }}</textarea>
        @error('alamat') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <button type="submit">Simpan</button>
</form>
@endsection
