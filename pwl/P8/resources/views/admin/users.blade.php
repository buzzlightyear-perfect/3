@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<h3>Kelola Pengguna Sistem</h3>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr bgcolor="#E2E8F0">
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Terdaftar</th>
    </tr>
    @forelse ($daftar_user as $user)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->created_at->format('d-m-Y H:i') }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="4" align="center">Belum ada pengguna terdaftar.</td>
    </tr>
    @endforelse
</table>

<p><a href="{{ route('admin.dashboard') }}">&laquo; Kembali ke Dashboard</a></p>
@endsection
