@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<h3>Form Edit Mahasiswa</h3>
<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
    @csrf
    @method('PUT')
    <p>
        <label for="nim">NIM</label><br>
        <input type="text" id="nim" name="nim" value="{{ $mahasiswa->nim }}" readonly>
    </p>
    <p>
        <label for="nama">Nama Lengkap</label><br>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required>
        @error('nama') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" value="{{ old('email', $mahasiswa->email) }}" required>
        @error('email') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="jurusan">Program Studi</label><br>
        <select id="jurusan" name="jurusan" required>
            @foreach (['Informatika', 'Sistem Informasi', 'Teknik Elektro'] as $jurusan)
                <option value="{{ $jurusan }}" {{ old('jurusan', $mahasiswa->jurusan) == $jurusan ? 'selected' : '' }}>{{ $jurusan }}</option>
            @endforeach
        </select>
        @error('jurusan') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <p>
        <label for="alamat">Alamat</label><br>
        <textarea id="alamat" name="alamat" rows="3">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
        @error('alamat') <span style="color: red;">{{ $message }}</span> @enderror
    </p>
    <button type="submit">Perbarui</button>
    <a href="{{ route('mahasiswa.index') }}">Batal</a>
</form>
@endsection
