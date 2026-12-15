<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = ['nim', 'nama', 'prodi'];

    public function nilais() { return $this->hasMany(Nilai::class); }

    // PERULANGAN (foreach) + SWITCH-CASE: hitung IPK
    public function ipk(): float
    {
        $totalMutu = 0; $totalSks = 0;
        foreach ($this->nilais()->with('mataKuliah')->get() as $n) {
            switch ($n->grade) {
                case 'A': $bobot = 4; break;
                case 'B': $bobot = 3; break;
                case 'C': $bobot = 2; break;
                case 'D': $bobot = 1; break;
                default:  $bobot = 0;
            }
            $totalMutu += $bobot * $n->mataKuliah->sks;
            $totalSks += $n->mataKuliah->sks;
        }
        return $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0;
    }
}
