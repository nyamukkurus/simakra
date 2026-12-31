<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Agenda;
use App\Support\KelasAktif;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        if (!$kelas) {
            return view('beranda.kosong');
        }
        $tanggal = now()->toDateString();
        $absensi = $kelas->siswa()->with(['absensi' => fn ($q) => $q->where('tanggal', $tanggal)])
            ->get()->flatMap(fn ($siswa) => $siswa->absensi)->groupBy('status')->map->count();
        $sakitIzin = $kelas->siswa()->with(['absensi' => fn ($q) => $q->where('tanggal', $tanggal)->whereIn('status', ['S', 'I'])])
            ->get()->filter(fn ($siswa) => $siswa->absensi->isNotEmpty());
        $agenda = Agenda::where('kelas_id', $kelas->id)->where('tanggal', $tanggal)->orderBy('waktu')->get();
        $rekapSekolah = collect();
        if ($request->user()->peran === 'admin') {
            $rekapSekolah = Absensi::where('tanggal', $tanggal)->get()->groupBy('status')->map->count();
        }
        return view('beranda.index', compact('kelas', 'absensi', 'sakitIzin', 'agenda', 'rekapSekolah'));
    }

    public function pilihKelas(Request $request, int $kelas)
    {
        KelasAktif::pilih($request, $kelas);
        return redirect()->route('beranda');
    }

    public function tambahAgenda(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'waktu' => ['nullable'],
        ]);
        Agenda::create([
            'kelas_id' => $kelas->id,
            'tanggal' => now()->toDateString(),
            'judul' => $data['judul'],
            'waktu' => $data['waktu'] ?: null,
        ]);
        return back();
    }

    public function hapusAgenda(Request $request, Agenda $agenda)
    {
        $kelas = KelasAktif::ambil($request);
        abort_unless($agenda->kelas_id === $kelas->id, 403);
        $agenda->delete();
        return back();
    }
}
