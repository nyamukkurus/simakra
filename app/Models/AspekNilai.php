<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AspekNilai extends Model
{
    protected $table = 'aspek_nilai';

    protected $fillable = [
        'kelas_id',
        'nama_aspek',
        'kode_singkat',
    ];

    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'aspek_nilai_id');
    }
}
