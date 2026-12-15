<?php
namespace App\Http\Controllers;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $r)
    {
        $q = $r->query('q');
        $query = MataKuliah::orderBy('kode');

        // PENCARIAN (if-then): cari berdasarkan kode atau nama
        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('kode', 'like', "%$q%")->orWhere('nama', 'like', "%$q%");
            });
        }
        return view('matakuliah.index', ['items' => $query->get(), 'q' => $q]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'kode' => 'required|string|max:10|unique:mata_kuliahs,kode',
            'nama' => 'required|string|max:100',
            'sks' => 'required|integer|min:1|max:6',
        ]);
        MataKuliah::create($data);
        return back()->with('ok', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $matakuliah)
    {
        return view('matakuliah.edit', ['m' => $matakuliah]);
    }

    public function update(Request $r, MataKuliah $matakuliah)
    {
        $data = $r->validate([
            'kode' => 'required|string|max:10|unique:mata_kuliahs,kode,' . $matakuliah->id,
            'nama' => 'required|string|max:100',
            'sks' => 'required|integer|min:1|max:6',
        ]);
        $matakuliah->update($data);
        return redirect()->route('matakuliah.index')->with('ok', 'Mata kuliah diperbarui.');
    }

    public function destroy(MataKuliah $matakuliah)
    {
        $matakuliah->delete();
        return back()->with('ok', 'Mata kuliah dihapus.');
    }
}
