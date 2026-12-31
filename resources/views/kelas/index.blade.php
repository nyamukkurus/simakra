@extends('layouts.utama')
@section('title', 'Kelas · SimakRA')
@section('content')
<div x-data="{id:null,nis:'',nama_lengkap:'',nama_panggilan:'',jenis_kelamin:'L',nama_wali:'',nomor_wa_wali:'',guruId:null,guruNama:'',guruEmail:'',guruPassword:'',guruHp:'',kelasId:null,kelasNama:'',kelasTahun:'',kelasKkm:75,kelasGuru:''}" class="space-y-5">
    <div><h1 class="text-xl font-black text-emerald-900">Pengaturan Kelas & Siswa</h1><p class="text-xs text-slate-500">{{ $kelas->nama_kelas }} · {{ $kelas->tahun_ajaran }}</p></div>
    <div class="rounded-3xl bg-white p-5 shadow-sm">
        <h2 class="font-black text-emerald-900">Tambah / Edit Siswa</h2>
        <form method="POST" action="{{ route('kelas.siswa.simpan') }}" class="mt-3 grid gap-2 sm:grid-cols-2">@csrf<input type="hidden" name="id" x-model="id">
            <input name="nis" x-model="nis" placeholder="NIS (opsional)" class="rounded-xl border-slate-200 px-3 py-2">
            <input name="nama_lengkap" x-model="nama_lengkap" required placeholder="Nama lengkap" class="rounded-xl border-slate-200 px-3 py-2">
            <input name="nama_panggilan" x-model="nama_panggilan" placeholder="Nama panggilan" class="rounded-xl border-slate-200 px-3 py-2">
            <select name="jenis_kelamin" x-model="jenis_kelamin" class="rounded-xl border-slate-200 px-3 py-2"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
            <input name="nama_wali" x-model="nama_wali" required placeholder="Nama wali" class="rounded-xl border-slate-200 px-3 py-2">
            <input name="nomor_wa_wali" x-model="nomor_wa_wali" required placeholder="Nomor WA wali" class="rounded-xl border-slate-200 px-3 py-2">
            <button class="sm:col-span-2 rounded-xl bg-emerald-700 py-3 font-bold text-white">Simpan Siswa</button>
        </form>
    </div>
    <div class="overflow-x-auto rounded-3xl bg-white shadow-sm">
        <table class="w-full text-left text-sm"><thead class="bg-emerald-50 text-xs text-emerald-900"><tr><th class="p-3">Nama</th><th>Wali</th><th>WA</th><th>Aksi</th></tr></thead><tbody>
        @foreach($siswa as $item)<tr class="border-t"><td class="p-3 font-semibold">{{ $item->nama_lengkap }}</td><td>{{ $item->nama_wali }}</td><td>{{ $item->nomor_wa_wali }}</td><td class="flex gap-2 p-3"><button @click="id={{ $item->id }};nis=@js($item->nis);nama_lengkap=@js($item->nama_lengkap);nama_panggilan=@js($item->nama_panggilan);jenis_kelamin=@js($item->jenis_kelamin);nama_wali=@js($item->nama_wali);nomor_wa_wali=@js($item->nomor_wa_wali)" class="text-xs text-emerald-700">Edit</button><form method="POST" action="{{ route('kelas.siswa.hapus',$item) }}">@csrf @method('DELETE')<button class="text-xs text-red-600">Hapus</button></form></td></tr>@endforeach
        </tbody></table>
    </div>
    @if(auth()->user()->peran === 'admin')
    <div class="grid gap-4 lg:grid-cols-2">
        <div class="rounded-3xl bg-white p-5 shadow-sm">
            <h2 class="font-black text-emerald-900">CRUD Akun Guru</h2>
            <form method="POST" action="{{ route('kelas.guru.simpan') }}" class="mt-3 space-y-2">@csrf<input type="hidden" name="id" x-model="guruId"><input name="nama_lengkap" x-model="guruNama" required placeholder="Nama lengkap" class="w-full rounded-xl border-slate-200 px-3 py-2"><input name="email" x-model="guruEmail" type="email" required placeholder="Email" class="w-full rounded-xl border-slate-200 px-3 py-2"><input name="password" x-model="guruPassword" type="password" placeholder="Password (kosongkan untuk tetap)" class="w-full rounded-xl border-slate-200 px-3 py-2"><input name="nomor_hp" x-model="guruHp" placeholder="Nomor HP" class="w-full rounded-xl border-slate-200 px-3 py-2"><button class="w-full rounded-xl bg-emerald-700 py-2.5 font-bold text-white">Simpan Guru</button></form>
            <div class="mt-4 space-y-2">@foreach($guru as $item)<div class="flex items-center justify-between rounded-xl bg-slate-50 p-3"><div><div class="font-semibold">{{ $item->nama_lengkap }}</div><div class="text-xs text-slate-500">{{ $item->email }}</div></div><div class="flex gap-2"><button @click="guruId={{ $item->id }};guruNama=@js($item->nama_lengkap);guruEmail=@js($item->email);guruHp=@js($item->nomor_hp)" class="text-xs text-emerald-700">Edit</button><form method="POST" action="{{ route('kelas.guru.hapus',$item) }}">@csrf @method('DELETE')<button class="text-xs text-red-600">Hapus</button></form></div></div>@endforeach</div>
        </div>
        <div class="rounded-3xl bg-white p-5 shadow-sm">
            <h2 class="font-black text-emerald-900">CRUD Kelas & Tahun Ajaran</h2>
            <form method="POST" action="{{ route('kelas.admin.simpan') }}" class="mt-3 space-y-2">@csrf<input type="hidden" name="id" x-model="kelasId"><input name="nama_kelas" x-model="kelasNama" required placeholder="Nama kelas" class="w-full rounded-xl border-slate-200 px-3 py-2"><input name="tahun_ajaran" x-model="kelasTahun" required placeholder="Contoh: 2026/2027" class="w-full rounded-xl border-slate-200 px-3 py-2"><input name="nilai_kkm" x-model="kelasKkm" type="number" required class="w-full rounded-xl border-slate-200 px-3 py-2"><select name="pengguna_id" x-model="kelasGuru" required class="w-full rounded-xl border-slate-200 px-3 py-2">@foreach($guru as $item)<option value="{{ $item->id }}">{{ $item->nama_lengkap }}</option>@endforeach</select><button class="w-full rounded-xl bg-emerald-700 py-2.5 font-bold text-white">Simpan Kelas</button></form>
            <div class="mt-4 space-y-2">@foreach($kelasSemua as $item)<div class="flex items-center justify-between rounded-xl bg-slate-50 p-3"><div><div class="font-semibold">{{ $item->nama_kelas }}</div><div class="text-xs text-slate-500">{{ $item->tahun_ajaran }} · {{ $item->waliKelas->nama_lengkap }}</div></div><div class="flex gap-2"><button @click="kelasId={{ $item->id }};kelasNama=@js($item->nama_kelas);kelasTahun=@js($item->tahun_ajaran);kelasKkm={{ $item->nilai_kkm }};kelasGuru='{{ $item->pengguna_id }}'" class="text-xs text-emerald-700">Edit</button><form method="POST" action="{{ route('kelas.admin.hapus',$item) }}">@csrf @method('DELETE')<button class="text-xs text-red-600">Hapus</button></form></div></div>@endforeach</div>
        </div>
    </div>
    @endif
</div>
@endsection
