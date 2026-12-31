<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanRapor extends Model
{
    protected $table = 'catatan_rapor';

    protected $fillable = [
        'kelas_id',
        'siswa_id',
        'semester',
        'tahun_ajaran',
        'catatan_khusus',
        'gaya_sapaan',
        'isi_narasi',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
