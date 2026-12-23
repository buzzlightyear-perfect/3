<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    public function index($mahasiswaId)
    {
        $mahasiswa = Mahasiswa::with(['jurusan', 'mataKuliah'])
            ->findOrFail($mahasiswaId);
        $daftar_mk = MataKuliah::orderBy('semester')->orderBy('kode_mk')->get();

        return view('krs.index', compact('mahasiswa', 'daftar_mk'));
    }

    public function store(Request $request, $mahasiswaId)
    {
        $mahasiswa = Mahasiswa::findOrFail($mahasiswaId);

        $validated = $request->validate([
            'mata_kuliah_id' => 'nullable|array',
            'mata_kuliah_id.*' => 'exists:mata_kuliah,id',
        ]);

        $pilihan = collect($validated['mata_kuliah_id'] ?? []);
        $nilaiLama = $mahasiswa->mataKuliah()
            ->pluck('mahasiswa_mata_kuliah.nilai_huruf', 'mata_kuliah.id');

        $sinkron = $pilihan->mapWithKeys(function ($id) use ($nilaiLama) {
            return [$id => ['nilai_huruf' => $nilaiLama[$id] ?? null]];
        })->all();

        $mahasiswa->mataKuliah()->sync($sinkron);

        return redirect()->route('krs.index', $mahasiswa->id)
            ->with('success', 'KRS berhasil disimpan.');
    }
}
