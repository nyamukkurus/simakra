<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';

    protected $fillable = [
        'kelas_id',
        'siswa_id',
        'aspek_nilai_id',
        'judul_penilaian',
        'tanggal',
        'skor',
        'is_susulan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_susulan' => 'boolean',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function aspekNilai()
    {
        return $this->belongsTo(AspekNilai::class, 'aspek_nilai_id');
    }
}
