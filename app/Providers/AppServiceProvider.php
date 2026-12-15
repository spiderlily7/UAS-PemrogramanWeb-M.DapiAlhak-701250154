<?php
namespace App\Providers;

use App\Models\Nilai;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // Data ringkasan untuk panel kanan di semua halaman dashboard
        View::composer('layouts.app', function ($view) {
            Carbon::setLocale('id');
            $perGrade = Nilai::selectRaw('grade, count(*) as total')->groupBy('grade')->pluck('total', 'grade');

            // PERULANGAN: sebaran grade A sampai E
            $sebaran = [];
            foreach (['A', 'B', 'C', 'D', 'E'] as $g) {
                $sebaran[$g] = (int) ($perGrade[$g] ?? 0);
            }

            $jumlah = array_sum($sebaran);
            $lulus = Nilai::where('status', 'Lulus')->count();
            $rata = Nilai::avg('nilai_akhir');

            $view->with('ringkas', [
                'jumlah' => $jumlah,
                'lulus' => $lulus,
                'tidak' => $jumlah - $lulus,
                'rata' => $rata === null ? '-' : number_format($rata, 1),
                'sebaran' => $sebaran,
                'tanggal' => Carbon::now('Asia/Jakarta')->translatedFormat('d F Y'),
            ]);
        });
    }
}
