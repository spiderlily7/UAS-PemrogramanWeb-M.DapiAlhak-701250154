<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $t) {
            $t->id(); $t->string('nim')->unique(); $t->string('nama'); $t->string('prodi'); $t->timestamps();
        });
        Schema::create('mata_kuliahs', function (Blueprint $t) {
            $t->id(); $t->string('kode')->unique(); $t->string('nama'); $t->unsignedTinyInteger('sks'); $t->timestamps();
        });
        Schema::create('nilais', function (Blueprint $t) {
            $t->id();
            $t->foreignId('mahasiswa_id')->constrained()->cascadeOnDelete();
            $t->foreignId('mata_kuliah_id')->constrained()->cascadeOnDelete();
            $t->decimal('tugas', 5, 2); $t->decimal('uts', 5, 2); $t->decimal('uas', 5, 2);
            $t->decimal('nilai_akhir', 5, 2); $t->string('grade', 2); $t->string('status');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('nilais'); Schema::dropIfExists('mata_kuliahs'); Schema::dropIfExists('mahasiswas');
    }
};
