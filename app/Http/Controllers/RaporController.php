<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\CatatanRapor;
use App\Models\Nilai;
use App\Support\KelasAktif;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    public function index(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        if (!$kelas) {
            return view('beranda.kosong');
        }
        $siswa = $kelas->siswa()->orderBy('nama_lengkap')->get();
        $siswaId = (int) $request->input('siswa', $siswa->first()?->id);
        $aktif = $siswa->firstWhere('id', $siswaId) ?? $siswa->first();
        $catatan = $aktif ? CatatanRapor::where('kelas_id', $kelas->id)->where('siswa_id', $aktif->id)->latest()->first() : null;
        return view('rapor.index', compact('kelas', 'siswa', 'aktif', 'catatan'));
    }

    public function generate(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        $data = $request->validate([
            'siswa_id' => ['required', 'integer'],
            'gaya_sapaan' => ['required', 'in:nama,ananda'],
            'catatan_khusus' => ['nullable', 'string'],
        ]);
        $siswa = $kelas->siswa()->whereKey($data['siswa_id'])->firstOrFail();
        $nilai = Nilai::where('kelas_id', $kelas->id)->where('siswa_id', $siswa->id)->with('aspekNilai')->get();
        $tertinggi = $nilai->sortByDesc('skor')->first();
        $perluLatihan = $nilai->where('skor', '<', $kelas->nilai_kkm)->sortBy('skor')->first();
        $absensi = Absensi::where('kelas_id', $kelas->id)->where('siswa_id', $siswa->id)->get()->groupBy('status')->map->count();
        $sapaan = $data['gaya_sapaan'] === 'nama' ? $siswa->nama_lengkap : 'Ananda ' . $siswa->nama_panggilan;
        $variasi = random_int(0, 2);
        $awal = [
            $sapaan . ' menunjukkan perkembangan yang positif. ',
            $sapaan . ' terus berkembang dengan baik selama pembelajaran. ',
            $sapaan . ' memperlihatkan kemajuan yang menggembirakan. ',
        ];
        $narasi = $awal[$variasi];
        $narasi .= $tertinggi ? 'Perkembangan terbaik terlihat pada ' . $tertinggi->aspekNilai->nama_aspek . ' dengan skor ' . $tertinggi->skor . '. ' : 'Perkembangan dinilai terus bertumbuh. ';
        $narasi .= $perluLatihan ? 'Perlu latihan tambahan pada ' . $perluLatihan->aspekNilai->nama_aspek . '. ' : 'Semua aspek telah mencapai KKM. ';
        $narasi .= 'Rekap kehadiran: sakit ' . ($absensi['S'] ?? 0) . ', izin ' . ($absensi['I'] ?? 0) . ', alpa ' . ($absensi['A'] ?? 0) . '. ';
        if ($data['catatan_khusus']) {
            $narasi .= $data['catatan_khusus'];
        }
        return response()->json(['narasi' => $narasi]);
    }

    public function simpan(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        $data = $request->validate([
            'siswa_id' => ['required', 'integer'],
            'semester' => ['required', 'string'],
            'tahun_ajaran' => ['required', 'string'],
            'catatan_khusus' => ['nullable', 'string'],
            'gaya_sapaan' => ['required', 'in:nama,ananda'],
            'isi_narasi' => ['required', 'string'],
        ]);
        $kelas->siswa()->whereKey($data['siswa_id'])->firstOrFail();
        CatatanRapor::updateOrCreate(
            [
                'kelas_id' => $kelas->id,
                'siswa_id' => $data['siswa_id'],
                'semester' => $data['semester'],
                'tahun_ajaran' => $data['tahun_ajaran'],
            ],
            [
                'catatan_khusus' => $data['catatan_khusus'],
                'gaya_sapaan' => $data['gaya_sapaan'],
                'isi_narasi' => $data['isi_narasi'],
            ]
        );
        return back()->with('berhasil', 'Catatan rapor tersimpan.');
    }
}
