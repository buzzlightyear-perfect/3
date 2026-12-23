@extends('layouts.app')

@section('title', 'KRS Mahasiswa')

@section('content')
<h3>Kartu Rencana Studi</h3>

<p>
    <a href="{{ route('mahasiswa.index') }}">&laquo; Kembali ke daftar</a> |
    <a href="{{ route('mahasiswa.show', $mahasiswa->id) }}">Detail Mahasiswa</a>
</p>

<p>
    <strong>NIM:</strong> {{ $mahasiswa->nim }} &nbsp;
    <strong>Nama:</strong> {{ $mahasiswa->nama }} &nbsp;
    <strong>Jurusan:</strong> {{ $mahasiswa->jurusan->nama_jurusan ?? 'Belum Ditentukan' }}
</p>

<form action="{{ route('krs.store', $mahasiswa->id) }}" method="POST">
    @csrf
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <tr bgcolor="#E2E8F0">
            <th>Pilih</th>
            <th>Kode</th>
            <th>Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Nilai</th>
        </tr>
        @foreach ($daftar_mk as $mk)
        @php($dipilih = $mahasiswa->mataKuliah->firstWhere('id', $mk->id))
        <tr>
            <td align="center">
                <input type="checkbox" name="mata_kuliah_id[]" value="{{ $mk->id }}"
                    {{ $dipilih ? 'checked' : '' }}>
            </td>
            <td>{{ $mk->kode_mk }}</td>
            <td>{{ $mk->nama_mk }}</td>
            <td>{{ $mk->sks }}</td>
            <td>{{ $mk->semester }}</td>
            <td>{{ $dipilih->pivot->nilai_huruf ?? '-' }}</td>
        </tr>
        @endforeach
    </table>
    <p>
        <button type="submit">Simpan KRS</button>
        <span>{{ $mahasiswa->mataKuliah->count() }} mata kuliah dipilih.</span>
    </p>
</form>
@endsection
