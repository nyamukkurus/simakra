@extends('layouts.utama')
@section('title', 'Beranda · SimakRA')
@section('content')
<div x-data="{modal:false}" class="space-y-5">
    <div class="rounded-3xl bg-gradient-to-br from-emerald-800 to-emerald-600 p-5 text-white shadow-xl shadow-emerald-900/10">
        <div class="text-xs text-emerald-100">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</div>
        <div class="mt-2 text-2xl font-black">{{ $kelas->nama_kelas }}</div>
        <div class="mt-1 text-sm text-emerald-100">Wali kelas: {{ $kelas->waliKelas->nama_lengkap }}</div>
    </div>
    <div class="grid grid-cols-4 gap-2">
        @foreach(['H'=>'Hadir','I'=>'Izin','S'=>'Sakit','A'=>'Alpa'] as $status=>$label)
        <div class="rounded-2xl bg-white p-3 text-center shadow-sm"><div class="text-2xl font-black text-emerald-800">{{ $absensi[$status] ?? 0 }}</div><div class="text-[10px] text-slate-500">{{ $label }}</div></div>
        @endforeach
    </div>
    @if(auth()->user()->peran === 'admin')
    <section class="rounded-3xl bg-amber-50 p-4">
        <h2 class="font-black text-amber-900">Rekap Kehadiran Seluruh Sekolah Hari Ini</h2>
        <div class="mt-3 grid grid-cols-4 gap-2 text-center">
            @foreach(['H'=>'Hadir','I'=>'Izin','S'=>'Sakit','A'=>'Alpa'] as $status=>$label)<div><div class="text-xl font-black text-amber-900">{{ $rekapSekolah[$status] ?? 0 }}</div><div class="text-[10px]">{{ $label }}</div></div>@endforeach
        </div>
    </section>
    @endif
    <section>
        <h2 class="mb-3 text-lg font-black text-emerald-900">Sakit / Izin Hari Ini</h2>
        <div class="space-y-2">
            @forelse($sakitIzin as $siswa)
            @php $abs = $siswa->absensi->first(); $pesan = 'Assalamu’alaikum Bapak/Ibu wali ' . $siswa->nama_panggilan . '. Semoga ' . $siswa->nama_panggilan . ' segera sembuh dan kembali beraktivitas. Kami doakan selalu sehat.'; @endphp
            <div class="flex items-center justify-between rounded-2xl bg-white p-4 shadow-sm">
                <div><div class="font-bold">{{ $siswa->nama_lengkap }}</div><div class="text-xs text-slate-500">{{ $abs->status === 'S' ? 'Sakit' : 'Izin' }} · {{ $abs->keterangan }}</div></div>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siswa->nomor_wa_wali) }}?text={{ urlencode($pesan) }}" target="_blank" class="rounded-xl bg-emerald-100 px-3 py-2 text-xs font-bold text-emerald-800">Hubungi WA</a>
            </div>
            @empty
            <div class="rounded-2xl bg-white p-4 text-sm text-slate-500">Tidak ada siswa sakit atau izin hari ini.</div>
            @endforelse
        </div>
    </section>
    <section>
        <div class="mb-3 flex items-center justify-between"><h2 class="text-lg font-black text-emerald-900">Agenda Hari Ini</h2><button @click="modal=true" class="rounded-xl bg-amber-100 px-3 py-2 text-xs font-bold text-amber-800">Tambah</button></div>
        <div class="space-y-2">
            @forelse($agenda as $item)
            <div class="flex items-center justify-between rounded-2xl bg-white p-4 shadow-sm"><div><div class="font-bold">{{ $item->judul }}</div><div class="text-xs text-slate-500">{{ $item->waktu ?? 'Tanpa waktu' }}</div></div><form method="POST" action="{{ route('agenda.hapus',$item) }}">@csrf @method('DELETE')<button class="text-xs text-red-600">Hapus</button></form></div>
            @empty
            <div class="rounded-2xl bg-white p-4 text-sm text-slate-500">Belum ada agenda hari ini.</div>
            @endforelse
        </div>
    </section>
    <div x-show="modal" x-cloak class="fixed inset-0 z-50 flex items-end bg-black/40 p-3 sm:items-center sm:justify-center">
        <div @click.outside="modal=false" class="w-full rounded-3xl bg-white p-5 sm:max-w-md">
            <h3 class="text-lg font-black">Tambah Agenda Cepat</h3>
            <form method="POST" action="{{ route('agenda.simpan') }}" class="mt-4 space-y-3">@csrf<input name="judul" required placeholder="Judul agenda" class="w-full rounded-xl border-slate-200 px-3 py-3"><input name="waktu" type="time" class="w-full rounded-xl border-slate-200 px-3 py-3"><button class="w-full rounded-xl bg-emerald-700 py-3 font-bold text-white">Simpan</button></form>
        </div>
    </div>
</div>
@endsection
