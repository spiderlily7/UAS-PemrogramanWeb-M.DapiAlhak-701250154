<?php
namespace App\Http\Controllers;
use App\Models\{Mahasiswa, MataKuliah, Nilai};
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $r)
    {
        $q = $r->query('q');
        $query = Nilai::with(['mahasiswa', 'mataKuliah'])->latest();

        // PENCARIAN (if-then): nama/NIM mahasiswa, kode/nama mata kuliah, grade, atau status
        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('grade', $q)
                  ->orWhere('status', 'like', "%$q%")
                  ->orWhereHas('mahasiswa', fn ($m) => $m->where('nama', 'like', "%$q%")->orWhere('nim', 'like', "%$q%"))
                  ->orWhereHas('mataKuliah', fn ($m) => $m->where('nama', 'like', "%$q%")->orWhere('kode', 'like', "%$q%"));
            });
        }

        return view('nilai.index', [
            'q' => $q,
            'items' => $query->get(),
            'mahasiswas' => Mahasiswa::orderBy('nama')->get(),
            'matakuliahs' => MataKuliah::orderBy('kode')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'tugas' => 'required|numeric|min:0|max:100',
            'uts' => 'required|numeric|min:0|max:100',
            'uas' => 'required|numeric|min:0|max:100',
        ]);

        // LOGIKA 1 (if-then): validasi data ganda
        $ada = Nilai::where('mahasiswa_id', $d['mahasiswa_id'])
            ->where('mata_kuliah_id', $d['mata_kuliah_id'])->exists();
        if ($ada) {
            return back()->withInput()->withErrors(['mahasiswa_id' => 'Nilai mahasiswa untuk mata kuliah ini sudah ada.']);
        }

        [$akhir, $grade, $status] = $this->hitung($d);
        Nilai::create($d + ['nilai_akhir' => $akhir, 'grade' => $grade, 'status' => $status]);
        return back()->with('ok', "Nilai disimpan: $akhir ($grade) - $status");
    }

    public function edit(Nilai $nilai)
    {
        return view('nilai.edit', ['n' => $nilai->load(['mahasiswa', 'mataKuliah'])]);
    }

    public function update(Request $r, Nilai $nilai)
    {
        $d = $r->validate([
            'tugas' => 'required|numeric|min:0|max:100',
            'uts' => 'required|numeric|min:0|max:100',
            'uas' => 'required|numeric|min:0|max:100',
        ]);
        [$akhir, $grade, $status] = $this->hitung($d);
        $nilai->update($d + ['nilai_akhir' => $akhir, 'grade' => $grade, 'status' => $status]);
        return redirect()->route('nilai.index')->with('ok', "Nilai diperbarui: $akhir ($grade) - $status");
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return back()->with('ok', 'Nilai dihapus.');
    }

    // Proses perhitungan dipakai bersama oleh store dan update
    private function hitung(array $d): array
    {
        // LOGIKA 2: nilai akhir (Tugas 30%, UTS 30%, UAS 40%)
        $akhir = round($d['tugas'] * 0.3 + $d['uts'] * 0.3 + $d['uas'] * 0.4, 2);

        // LOGIKA 3 (switch-case): konversi ke grade
        switch (true) {
            case $akhir >= 85: $grade = 'A'; break;
            case $akhir >= 70: $grade = 'B'; break;
            case $akhir >= 60: $grade = 'C'; break;
            case $akhir >= 50: $grade = 'D'; break;
            default:           $grade = 'E';
        }

        // LOGIKA 4 (if-then): status kelulusan
        if ($grade === 'D' || $grade === 'E') {
            $status = 'Tidak Lulus';
        } else {
            $status = 'Lulus';
        }
        return [$akhir, $grade, $status];
    }
}
