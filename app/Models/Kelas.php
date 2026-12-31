<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tahun_ajaran',
        'nilai_kkm',
        'pengguna_id',
    ];

    public function waliKelas()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }

    public function aspekNilai()
    {
        return $this->hasMany(AspekNilai::class, 'kelas_id');
    }

    public function agenda()
    {
        return $this->hasMany(Agenda::class, 'kelas_id');
    }
}
