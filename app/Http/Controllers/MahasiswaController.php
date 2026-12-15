<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $r)
    {
        $q = $r->query('q');
        $query = Mahasiswa::orderBy('nama');

        // PENCARIAN (if-then): cari berdasarkan nama, NIM, atau prodi
        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%$q%")
                  ->orWhere('nim', 'like', "%$q%")
                  ->orWhere('prodi', 'like', "%$q%");
            });
        }
        return view('mahasiswa.index', ['items' => $query->get(), 'q' => $q]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nim' => 'required|string|max:20|unique:mahasiswas,nim',
            'nama' => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
        ]);
        Mahasiswa::create($data);
        return back()->with('ok', 'Mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', ['m' => $mahasiswa]);
    }

    public function update(Request $r, Mahasiswa $mahasiswa)
    {
        $data = $r->validate([
            'nim' => 'required|string|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
        ]);
        $mahasiswa->update($data);
        return redirect()->route('mahasiswa.index')->with('ok', 'Data mahasiswa diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return back()->with('ok', 'Mahasiswa dihapus.');
    }
}
