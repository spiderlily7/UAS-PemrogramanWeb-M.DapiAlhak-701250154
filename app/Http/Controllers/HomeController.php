<?php
namespace App\Http\Controllers;
use App\Models\{Mahasiswa, MataKuliah, Nilai};

class HomeController extends Controller
{
    public function index()
    {
        $rata = Nilai::avg('nilai_akhir');
        // if-then: jika belum ada nilai, tampilkan strip
        if ($rata === null) {
            $rata = '-';
        } else {
            $rata = number_format($rata, 1);
        }

        return view('beranda', [
            'jmlMahasiswa' => Mahasiswa::count(),
            'jmlMatkul' => MataKuliah::count(),
            'jmlNilai' => Nilai::count(),
            'rata' => $rata,
        ]);
    }
}
