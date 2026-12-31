<?php

namespace App\Support;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasAktif
{
    public static function ambil(Request $request): ?Kelas
    {
        $pengguna = $request->user();
        $kelas = $pengguna->peran === 'admin'
            ? Kelas::query()->with('waliKelas')->orderBy('nama_kelas')->get()
            : Kelas::query()->where('pengguna_id', $pengguna->id)->with('waliKelas')->orderBy('nama_kelas')->get();
        $pilihan = (int) $request->session()->get('kelas_aktif');
        $aktif = $kelas->firstWhere('id', $pilihan) ?? $kelas->first();
        if ($aktif) {
            $request->session()->put('kelas_aktif', $aktif->id);
        }
        return $aktif;
    }

    public static function pilih(Request $request, int $kelasId): ?Kelas
    {
        $pengguna = $request->user();
        $query = Kelas::query()->whereKey($kelasId);
        if ($pengguna->peran !== 'admin') {
            $query->where('pengguna_id', $pengguna->id);
        }
        $kelas = $query->first();
        if ($kelas) {
            $request->session()->put('kelas_aktif', $kelas->id);
        }
        return $kelas;
    }
}
