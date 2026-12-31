<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Pengguna;
use App\Models\Siswa;
use App\Support\KelasAktif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        if (!$kelas) {
            return view('beranda.kosong');
        }
        $siswa = $kelas->siswa()->orderBy('nama_lengkap')->get();
        $guru = $request->user()->peran === 'admin' ? Pengguna::where('peran', 'guru')->get() : collect();
        $kelasSemua = $request->user()->peran === 'admin' ? Kelas::with('waliKelas')->get() : collect();
        return view('kelas.index', compact('kelas', 'siswa', 'guru', 'kelasSemua'));
    }

    public function siswaSimpan(Request $request)
    {
        $kelas = KelasAktif::ambil($request);
        $data = $request->validate([
            'id' => ['nullable', 'integer'],
            'nis' => ['nullable', 'string'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nama_panggilan' => ['nullable', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'nama_wali' => ['required', 'string', 'max:255'],
            'nomor_wa_wali' => ['required', 'string', 'max:30'],
        ]);
        $siswa = $data['id'] ? $kelas->siswa()->whereKey($data['id'])->firstOrFail() : new Siswa();
        $siswa->fill($data);
        $siswa->kelas_id = $kelas->id;
        $siswa->save();
        return back()->with('berhasil', 'Data siswa tersimpan.');
    }

    public function siswaHapus(Request $request, Siswa $siswa)
    {
        $kelas = KelasAktif::ambil($request);
        abort_unless($siswa->kelas_id === $kelas->id, 403);
        $siswa->delete();
        return back();
    }

    public function guruSimpan(Request $request)
    {
        abort_unless($request->user()->peran === 'admin', 403);
        $data = $request->validate([
            'id' => ['nullable', 'integer'],
            'nama_lengkap' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['nullable', 'string', 'min:6'],
            'nomor_hp' => ['nullable', 'string'],
        ]);
        $guru = $data['id'] ? Pengguna::where('peran', 'guru')->whereKey($data['id'])->firstOrFail() : new Pengguna();
        $guru->nama_lengkap = $data['nama_lengkap'];
        $guru->email = $data['email'];
        $guru->peran = 'guru';
        $guru->nomor_hp = $data['nomor_hp'];
        if ($data['password']) {
            $guru->password = Hash::make($data['password']);
        } elseif (!$guru->exists) {
            $guru->password = Hash::make('password');
        }
        $guru->save();
        return back();
    }

    public function kelasSimpan(Request $request)
    {
        abort_unless($request->user()->peran === 'admin', 403);
        $data = $request->validate([
            'id' => ['nullable', 'integer'],
            'nama_kelas' => ['required', 'string'],
            'tahun_ajaran' => ['required', 'string'],
            'nilai_kkm' => ['required', 'integer', 'between:0,100'],
            'pengguna_id' => ['required', 'integer', 'exists:pengguna,id'],
        ]);
        $kelas = $data['id'] ? Kelas::whereKey($data['id'])->firstOrFail() : new Kelas();
        $kelas->fill($data);
        $kelas->save();
        return back();
    }

    public function guruHapus(Request $request, Pengguna $pengguna)
    {
        abort_unless($request->user()->peran === 'admin' && $pengguna->peran === 'guru', 403);
        $pengguna->delete();
        return back();
    }

    public function kelasHapus(Request $request, Kelas $kelas)
    {
        abort_unless($request->user()->peran === 'admin', 403);
        $kelas->delete();
        return back();
    }
}
