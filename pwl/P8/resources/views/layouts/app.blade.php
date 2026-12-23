<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Praktikum Laravel')</title>
</head>
<body>
<header>
    <h2>Sistem Informasi Akademik</h2>
    <nav>
        <a href="{{ route('mahasiswa.index') }}">Daftar Mahasiswa</a> |
        <a href="{{ route('mahasiswa.create') }}">+ Tambah Mahasiswa</a> |
        <a href="{{ route('session.index') }}">Latihan Session</a>
        @if(session()->has('role'))
            | Login sebagai <strong>{{ session('username') }}</strong> ({{ session('role') }})
        @endif
    </nav>
    <hr>
</header>
<main>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif
    @yield('content')
</main>
<footer>
    <hr>
    <p>&copy; 2024 Laboratorium Teknologi Web - Universitas Jenderal Achmad Yani</p>
</footer>
</body>
</html>
