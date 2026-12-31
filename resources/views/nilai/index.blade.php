@extends('layouts.utama')
@section('title', 'Nilai · SimakRA')
@section('content')
<div x-data="{modal:false}" class="space-y-5">
    <div class="flex items-center justify-between"><div><h1 class="text-xl font-black text-emerald-900">Nilai & Perkembangan</h1><p class="text-xs text-slate-500">{{ $kelas->nama_kelas }} · KKM {{ $kelas->nilai_kkm }}</p></div><div class="flex gap-2"><button @click="modal=true" class="rounded-xl bg-amber-100 px-3 py-2 text-xs font-bold text-amber-800">Aspek</button><a href="{{ route('nilai.export') }}" class="rounded-xl bg-emerald-700 px-3 py-2 text-xs font-bold text-white">Export CSV</a></div></div>
    <form method="POST" action="{{ route('nilai.simpan') }}" class="grid gap-2 rounded-3xl bg-white p-4 shadow-sm sm:grid-cols-6">@csrf
        <select name="siswa_id" required class="rounded-xl border-slate-200 px-3 py-2 text-sm">@foreach($siswa as $item)<option value="{{ $item->id }}">{{ $item->nama_lengkap }}</option>@endforeach</select>
        <select name="aspek_nilai_id" required class="rounded-xl border-slate-200 px-3 py-2 text-sm">@foreach($aspek as $item)<option value="{{ $item->id }}">{{ $item->nama_aspek }}</option>@endforeach</select>
        <input name="judul_penilaian" required placeholder="Judul penilaian" class="rounded-xl border-slate-200 px-3 py-2 text-sm">
        <input name="tanggal" type="date" required value="{{ now()->toDateString() }}" class="rounded-xl border-slate-200 px-3 py-2 text-sm">
        <input name="skor" type="number" min="0" max="100" placeholder="0-100" class="rounded-xl border-slate-200 px-3 py-2 text-sm">
        <button class="rounded-xl bg-emerald-700 px-3 py-2 text-sm font-bold text-white">Simpan</button>
        <label class="sm:col-span-6 flex items-center gap-2 text-xs"><input name="is_susulan" type="checkbox" value="1" class="rounded text-emerald-700"> Penilaian susulan</label>
    </form>
    <div class="overflow-x-auto rounded-3xl bg-white shadow-sm">
        <table class="w-full text-left text-sm"><thead class="bg-emerald-50 text-xs text-emerald-900"><tr><th class="p-3">Aspek</th><th>Rata-rata</th><th>Tertinggi</th><th>Dibawah KKM</th></tr></thead><tbody>
        @foreach($rekap as $item)<tr class="border-t"><td class="p-3 font-semibold">{{ $item['aspek']->nama_aspek }}</td><td>{{ number_format($item['rata'] ?? 0,1) }}</td><td>{{ $item['tertinggi'] ?? '-' }}</td><td>{{ $item['dibawah_kkm'] }}</td></tr>@endforeach
        </tbody></table>
    </div>
    <div class="overflow-x-auto rounded-3xl bg-white shadow-sm">
        <table class="w-full text-left text-sm"><thead class="bg-emerald-50 text-xs text-emerald-900"><tr><th class="p-3">Siswa</th><th>Aspek</th><th>Penilaian</th><th>Skor</th></tr></thead><tbody>
        @foreach($siswa as $item)
        @foreach($item->nilai as $nilai)<tr class="border-t"><td class="p-3">{{ $item->nama_lengkap }}</td><td>{{ $nilai->aspekNilai->nama_aspek }}</td><td>{{ $nilai->judul_penilaian }}</td><td class="font-black">{{ $nilai->skor ?? '-' }}</td></tr>@endforeach
        @endforeach
        </tbody></table>
    </div>
    <div x-show="modal" x-cloak class="fixed inset-0 z-50 flex items-end bg-black/40 p-3"><div @click.outside="modal=false" class="w-full rounded-3xl bg-white p-5"><h3 class="font-black">Tambah Aspek Penilaian</h3><form method="POST" action="{{ route('nilai.aspek') }}" class="mt-3 space-y-2">@csrf<input name="nama_aspek" required placeholder="Nama aspek" class="w-full rounded-xl border-slate-200 px-3 py-2"><input name="kode_singkat" required placeholder="Kode singkat" class="w-full rounded-xl border-slate-200 px-3 py-2"><button class="w-full rounded-xl bg-emerald-700 py-2.5 font-bold text-white">Simpan</button></form></div></div>
</div>
@endsection
