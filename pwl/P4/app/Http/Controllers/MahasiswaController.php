
<?php


use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan data dengan pagination
    public function index()
    {
        $daftar_mhs = Mahasiswa::latest()->paginate(5);

        return view('mahasiswa.index', compact('daftar_mhs'));
    }

    // Menampilkan form tambah mahasiswa
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Menyimpan data mahasiswa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'     => 'required|unique:mahasiswa,nim|numeric',
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email|unique:mahasiswa,email',
            'jurusan' => 'required|string',
            'alamat'  => 'nullable|string',
        ]);

        Mahasiswa::create($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    // Menampilkan form edit mahasiswa
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // Memperbarui data mahasiswa
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email|unique:mahasiswa,email,' . $mahasiswa->id,
            'jurusan' => 'required|string',
            'alamat'  => 'nullable|string',
        ]);

        $mahasiswa->update($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    // Menghapus data mahasiswa
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil dihapus!');
    }
}
