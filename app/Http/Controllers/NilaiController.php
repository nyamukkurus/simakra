<?php

namespace App\Http\Controllers;

use App\Models\AspekNilai;
use App\Models\Nilai;
use App\Support\KelasAktif;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        if (!$kelas) {
            return view('beranda.kosong');
        }
        $aspek = $kelas->aspekNilai()->orderBy('nama_aspek')->get();
        $siswa = $kelas->siswa()->with(['nilai.aspekNilai'])->orderBy('nama_lengkap')->get();
        $rekap = $aspek->map(function ($item) use ($siswa, $kelas) {
            $skor = $siswa->flatMap(fn ($s) => $s->nilai)->where('aspek_nilai_id', $item->id)->pluck('skor')->filter(fn ($x) => $x !== null);
            return [
                'aspek' => $item,
                'rata' => $skor->avg(),
                'tertinggi' => $skor->max(),
                'dibawah_kkm' => $siswa->filter(function ($s) use ($item, $kelas) {
                    return $s->nilai->where('aspek_nilai_id', $item->id)->pluck('skor')->filter(fn ($x) => $x !== null && $x < $kelas->nilai_kkm)->isNotEmpty();
                })->count(),
            ];
        });
        return view('nilai.index', compact('kelas', 'aspek', 'siswa', 'rekap'));
    }

    public function simpan(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        $data = $request->validate([
            'siswa_id' => ['required', 'integer'],
            'aspek_nilai_id' => ['required', 'integer'],
            'judul_penilaian' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'skor' => ['nullable', 'integer', 'between:0,100'],
            'is_susulan' => ['nullable', 'boolean'],
        ]);
        $siswa = $kelas->siswa()->whereKey($data['siswa_id'])->firstOrFail();
        $aspek = $kelas->aspekNilai()->whereKey($data['aspek_nilai_id'])->firstOrFail();
        Nilai::create([
            'kelas_id' => $kelas->id,
            'siswa_id' => $siswa->id,
            'aspek_nilai_id' => $aspek->id,
            'judul_penilaian' => $data['judul_penilaian'],
            'tanggal' => $data['tanggal'],
            'skor' => $data['skor'],
            'is_susulan' => $request->boolean('is_susulan'),
        ]);
        return back()->with('berhasil', 'Nilai tersimpan.');
    }

    public function tambahAspek(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        $data = $request->validate([
            'nama_aspek' => ['required', 'string', 'max:255'],
            'kode_singkat' => ['required', 'string', 'max:20'],
        ]);
        AspekNilai::create([...$data, 'kelas_id' => $kelas->id]);
        return back();
    }

    public function export(Request $request): StreamedResponse
    {
        $kelas = KelasAktif::ambil($request);
        $rows = Nilai::where('kelas_id', $kelas->id)->with(['siswa', 'aspekNilai'])->get();
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Nama Siswa', 'Aspek', 'Penilaian', 'Tanggal', 'Skor', 'Susulan']);
            foreach ($rows as $row) {
                fputcsv($out, [$row->siswa->nama_lengkap, $row->aspekNilai->nama_aspek, $row->judul_penilaian, $row->tanggal->toDateString(), $row->skor, $row->is_susulan ? 'Ya' : 'Tidak']);
            }
            fclose($out);
        }, 'nilai-' . str_replace(' ', '-', strtolower($kelas->nama_kelas)) . '.csv');
    }
}
