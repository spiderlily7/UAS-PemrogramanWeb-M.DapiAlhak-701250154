<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.index', ['items' => Mahasiswa::orderBy('nama')->get()]);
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
