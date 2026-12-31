<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Absensi;
use App\Models\AspekNilai;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Pengguna;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = Pengguna::create([
            'nama_lengkap' => 'Administrator RA Nurul Yaqin',
            'email' => 'admin@ranurulyaqin.sch.id',
            'password' => Hash::make('password'),
            'peran' => 'admin',
            'nomor_hp' => '628000000000',
        ]);
        $guruA = Pengguna::create([
            'nama_lengkap' => 'Ibu Siti Aminah',
            'email' => 'siti@ranurulyaqin.sch.id',
            'password' => Hash::make('password'),
            'peran' => 'guru',
            'nomor_hp' => '628111111111',
        ]);
        $guruB = Pengguna::create([
            'nama_lengkap' => 'Bapak Ahmad Fauzi',
            'email' => 'ahmad@ranurulyaqin.sch.id',
            'password' => Hash::make('password'),
            'peran' => 'guru',
            'nomor_hp' => '628222222222',
        ]);
        $kelasA = Kelas::create([
            'nama_kelas' => 'Kelompok A',
            'tahun_ajaran' => '2026/2027',
            'nilai_kkm' => 75,
            'pengguna_id' => $guruA->id,
        ]);
        $kelasB = Kelas::create([
            'nama_kelas' => 'Kelompok B1',
            'tahun_ajaran' => '2026/2027',
            'nilai_kkm' => 75,
            'pengguna_id' => $guruB->id,
        ]);
        $nama = ['Zaidan', 'Aisyah', 'Fatimah', 'Rafa', 'Nayla', 'Rayyan', 'Maryam', 'Bilal', 'Hana', 'Dzaky'];
        foreach ($nama as $index => $namaSiswa) {
            $kelas = $index < 5 ? $kelasA : $kelasB;
            Siswa::create([
                'kelas_id' => $kelas->id,
                'nis' => 'RA-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'nama_lengkap' => $namaSiswa . ' Nurul Yaqin',
                'nama_panggilan' => $namaSiswa,
                'jenis_kelamin' => $index % 2 === 0 ? 'L' : 'P',
                'nama_wali' => 'Wali ' . $namaSiswa,
                'nomor_wa_wali' => '628500000' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
            ]);
        }
        foreach ([$kelasA, $kelasB] as $kelas) {
            foreach ([['Nilai Agama & Moral', 'AGM'], ['Jati Diri', 'JD'], ['Literasi & STEAM', 'LST']] as $aspek) {
                AspekNilai::create([
                    'kelas_id' => $kelas->id,
                    'nama_aspek' => $aspek[0],
                    'kode_singkat' => $aspek[1],
                ]);
            }
        }
        foreach ([$kelasA, $kelasB] as $kelas) {
            $aspek = $kelas->aspekNilai()->get();
            foreach ($kelas->siswa()->get() as $index => $siswa) {
                Absensi::updateOrCreate(
                    ['siswa_id' => $siswa->id, 'tanggal' => now()->toDateString()],
                    ['kelas_id' => $kelas->id, 'status' => $index === 0 ? 'S' : 'H', 'keterangan' => $index === 0 ? 'Demam ringan' : null, 'dicatat_oleh' => $kelas->pengguna_id]
                );
                foreach ($aspek as $aspekIndex => $item) {
                    Nilai::create([
                        'kelas_id' => $kelas->id,
                        'siswa_id' => $siswa->id,
                        'aspek_nilai_id' => $item->id,
                        'judul_penilaian' => 'Observasi Minggu ' . ($aspekIndex + 1),
                        'tanggal' => now()->toDateString(),
                        'skor' => 70 + (($index + $aspekIndex) % 25),
                        'is_susulan' => false,
                    ]);
                }
            }
        } User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
