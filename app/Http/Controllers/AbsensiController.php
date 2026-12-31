<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Support\KelasAktif;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        if (!$kelas) {
            return view('beranda.kosong');
        }
        $tanggal = $request->date('tanggal', now()->toDateString());
        $siswa = $kelas->siswa()->with(['absensi' => fn ($q) => $q->where('tanggal', $tanggal)])
            ->orderBy('nama_lengkap')->get();
        $ringkasan = ['H' => 0, 'I' => 0, 'S' => 0, 'A' => 0];
        foreach ($siswa as $item) {
            $status = $item->absensi->first()?->status;
            if ($status) {
                $ringkasan[$status]++;
            }
        }
        return view('absensi.index', compact('kelas', 'siswa', 'tanggal', 'ringkasan'));
    }

    public function simpan(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        $data = $request->validate([
            'siswa_id' => ['required', 'integer'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'in:H,I,S,A'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
        $siswa = $kelas->siswa()->whereKey($data['siswa_id'])->firstOrFail();
        Absensi::updateOrCreate(
            ['siswa_id' => $siswa->id, 'tanggal' => $data['tanggal']],
            [
                'kelas_id' => $kelas->id,
                'status' => $data['status'],
                'keterangan' => $data['keterangan'],
                'dicatat_oleh' => $request->user()->id,
            ]
        );
        return response()->json(['tersimpan' => true]);
    }

    public function semuaHadir(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        $tanggal = $request->validate(['tanggal' => ['required', 'date']])['tanggal'];
        foreach ($kelas->siswa()->get() as $siswa) {
            Absensi::updateOrCreate(
                ['siswa_id' => $siswa->id, 'tanggal' => $tanggal],
                ['kelas_id' => $kelas->id, 'status' => 'H', 'dicatat_oleh' => $request->user()->id]
            );
        }
        return back();
    }
}
