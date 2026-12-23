@extends('layouts.app')

@section('title', 'Latihan Session & Middleware')

@section('content')
<h3>Latihan Session &amp; Middleware</h3>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th align="left">Kunci Session</th>
        <th align="left">Nilai</th>
    </tr>
    <tr>
        <td><code>user_id</code></td>
        <td>{{ session('user_id', '-') }}</td>
    </tr>
    <tr>
        <td><code>username</code></td>
        <td>{{ $username }}</td>
    </tr>
    <tr>
        <td><code>role</code></td>
        <td>{{ $role ?? '-' }}</td>
    </tr>
    <tr>
        <td><code>has('role')</code></td>
        <td>{{ $punyaRole ? 'true' : 'false' }}</td>
    </tr>
</table>

{{-- Flash data hanya bertahan untuk satu request berikutnya --}}
@if(session('status'))
    <p style="color: green;">{{ session('status') }}</p>
@endif

<h4>Aksi Session</h4>
<form action="{{ route('session.masuk-admin') }}" method="POST" style="display: inline;">
    @csrf
    <button type="submit">Simpan session (role: admin)</button>
</form>
<form action="{{ route('session.masuk-user') }}" method="POST" style="display: inline;">
    @csrf
    <button type="submit">Simpan session (role: user)</button>
</form>
<form action="{{ route('session.hapus-role') }}" method="POST" style="display: inline;">
    @csrf
    <button type="submit">forget('role')</button>
</form>
<form action="{{ route('session.flush') }}" method="POST" style="display: inline;">
    @csrf
    <button type="submit">flush() semua session</button>
</form>

<h4>Uji Middleware 'admin'</h4>
<p>
    <a href="{{ route('admin.dashboard') }}">Buka /admin/dashboard</a> |
    <a href="{{ route('admin.users') }}">Buka /admin/kelola-pengguna</a>
</p>
<p>
    <small>
        Akses akan diterima hanya jika session <code>role</code> bernilai <code>admin</code>.
        Jika bukan, middleware mengembalikan pesan "Akses ditolak!".
    </small>
</p>
@endsection
