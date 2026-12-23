<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan data dengan Eager Loading relasi jurusan
    public function index()
    {
        $daftar_mhs = Mahasiswa::with('jurusan')->latest()->get();

        return view('mahasiswa.index', compact('daftar_mhs'));
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::with(['jurusan', 'profil', 'mataKuliah'])
            ->findOrFail($id);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function create()
    {
        $daftar_jurusan = Jurusan::orderBy('nama_jurusan')->get();

        return view('mahasiswa.create', compact('daftar_jurusan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswa,nim|numeric',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:mahasiswa,email',
            'jurusan_id' => 'nullable|exists:jurusan,id',
            'alamat' => 'nullable|string',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $daftar_jurusan = Jurusan::orderBy('nama_jurusan')->get();

        return view('mahasiswa.edit', compact('mahasiswa', 'daftar_jurusan'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:mahasiswa,email,'.$mahasiswa->id,
            'jurusan_id' => 'nullable|exists:jurusan,id',
            'alamat' => 'nullable|string',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil dihapus!');
    }
}
