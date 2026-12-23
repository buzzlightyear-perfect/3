@extends('layouts.app')

@section('title', 'Dashboard Administrator')

@section('content')
<h3>Dashboard Administrator</h3>

<p>Selamat datang, <strong>{{ session('nama') }}</strong>. Anda masuk sebagai <strong>{{ session('role') }}</strong>.</p>

<ul>
    <li>ID Pengguna pada session: {{ session('user_id') }}</li>
    <li>Total session yang tersimpan dikelola oleh driver <code>{{ config('session.driver') }}</code>.</li>
</ul>

<p>
    <a href="{{ route('admin.users') }}">Kelola Pengguna</a> |
    <a href="{{ route('mahasiswa.index') }}">Kelola Data Mahasiswa</a>
</p>
@endsection
