@extends('layouts.utama')
@section('title', 'Rapor · SimakRA')
@section('content')
<div x-data="{narasi:@js($catatan?->isi_narasi ?? ''),gaya:@js($catatan?->gaya_sapaan ?? 'nama'),khusus:@js($catatan?->catatan_khusus ?? ''),siswa:{{ $aktif?->id ?? 'null' }} }" class="space-y-4">
    <div><h1 class="text-xl font-black text-emerald-900">Catatan Rapor Otomatis</h1><p class="text-xs text-slate-500">{{ $kelas->nama_kelas }}</p></div>
    <form method="GET" action="{{ route('rapor.index') }}"><select name="siswa" onchange="this.form.submit()" class="w-full rounded-2xl border-emerald-200 bg-white px-4 py-3">@foreach($siswa as $item)<option value="{{ $item->id }}" @selected($aktif?->id === $item->id)>{{ $item->nama_lengkap }}</option>@endforeach</select></form>
    <div class="rounded-3xl bg-white p-5 shadow-sm">
        <div class="flex flex-wrap gap-2">
            <button @click="generate()" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-bold text-white">Buat Draf Otomatis</button>
            <button @click="generate()" class="rounded-xl bg-amber-100 px-4 py-2.5 text-xs font-bold text-amber-800">Ganti Variasi Kalimat</button>
            <button @click="navigator.clipboard.writeText(narasi)" class="rounded-xl bg-slate-100 px-4 py-2.5 text-xs font-bold">Salin Teks</button>
            <button @click="window.print()" class="rounded-xl bg-slate-100 px-4 py-2.5 text-xs font-bold">Cetak / PDF</button>
        </div>
        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <div><label class="text-xs font-bold">Gaya Sapaan</label><select x-model="gaya" class="mt-1 w-full rounded-xl border-slate-200 px-3 py-2"><option value="nama">Sebut Nama</option><option value="ananda">Pakai Ananda</option></select></div>
            <div><label class="text-xs font-bold">Catatan Khusus</label><textarea x-model="khusus" rows="2" class="mt-1 w-full rounded-xl border-slate-200 px-3 py-2"></textarea></div>
        </div>
        <label class="mt-4 block text-xs font-bold">Narasi Catatan Wali Kelas</label>
        <textarea x-model="narasi" rows="8" class="mt-1 w-full rounded-2xl border-slate-200 px-4 py-3 text-sm leading-6"></textarea>
        <form method="POST" action="{{ route('rapor.simpan') }}" class="mt-3">@csrf<input type="hidden" name="siswa_id" value="{{ $aktif?->id }}"><input type="hidden" name="semester" value="Semester 1"><input type="hidden" name="tahun_ajaran" value="{{ $kelas->tahun_ajaran }}"><input type="hidden" name="gaya_sapaan" x-model="gaya"><input type="hidden" name="catatan_khusus" x-model="khusus"><input type="hidden" name="isi_narasi" x-model="narasi"><button class="w-full rounded-xl bg-emerald-700 py-3 font-bold text-white">Simpan Catatan Rapor</button></form>
    </div>
</div>
@endsection
@section('script')
<script>
function generate() {
    fetch('{{ route('rapor.generate') }}',{
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
        body:JSON.stringify({siswa_id:this.siswa,gaya_sapaan:this.gaya,catatan_khusus:this.khusus})
    }).then(r=>r.json()).then(d=>this.narasi=d.narasi);
}
</script>
@endsection
