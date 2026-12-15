<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $fillable = ['kode', 'nama', 'sks'];
    public function nilais() { return $this->hasMany(Nilai::class); }
}
