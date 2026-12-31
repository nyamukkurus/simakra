@extends('layouts.utama')
@section('title', 'Absensi · SimakRA')
@section('content')
<div x-data="{tanggal:'{{ $tanggal->toDateString() }}', tersimpan:{}, keterangan:{}}" class="space-y-4">
    <div class="flex items-center justify-between">
        <div><h1 class="text-xl font-black text-emerald-900">Absensi Harian</h1><p class="text-xs text-slate-500">{{ $kelas->nama_kelas }}</p></div>
        <input type="date" x-model="tanggal" onchange="window.location.href='{{ route('absensi.index') }}?tanggal='+this.value" value="{{ $tanggal->toDateString() }}" class="rounded-xl border-emerald-200 bg-white px-3 py-2 text-sm">
    </div>
    <div class="grid grid-cols-4 gap-2">
        @foreach(['H'=>'Hadir','I'=>'Izin','S'=>'Sakit','A'=>'Alpa'] as $status=>$label)
        <div class="rounded-2xl bg-white p-3 text-center shadow-sm"><div class="text-xl font-black text-emerald-800">{{ $ringkasan[$status] }}</div><div class="text-[10px] text-slate-500">{{ $label }}</div></div>
        @endforeach
    </div>
    <div class="flex gap-2">
        <form method="POST" action="{{ route('absensi.semua_hadir') }}">@csrf<input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}"><button class="rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-bold text-white">Semua Hadir</button></form>
        @php $pesan = 'Laporan absensi ' . $kelas->nama_kelas . ' tanggal ' . $tanggal->isoFormat('D MMMM YYYY') . ': Hadir ' . $ringkasan['H'] . ', Izin ' . $ringkasan['I'] . ', Sakit ' . $ringkasan['S'] . ', Alpa ' . $ringkasan['A'] . '.'; @endphp
        <a href="https://wa.me/?text={{ urlencode($pesan) }}" target="_blank" class="rounded-xl bg-amber-100 px-4 py-2.5 text-xs font-bold text-amber-800">Salin / Kirim WA</a>
    </div>
    <div class="space-y-2">
        @foreach($siswa as $item)
        @php $abs = $item->absensi->first(); @endphp
        <div x-data="{status:'{{ $abs?->status ?? '' }}', ket:'{{ $abs?->keterangan ?? '' }}'}" class="rounded-2xl bg-white p-3 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0"><div class="truncate font-bold">{{ $item->nama_lengkap }}</div><div x-show="tersimpan[{{ $item->id }}]" class="text-[10px] font-bold text-emerald-600">Tersimpan</div></div>
                <div class="flex gap-1">
                    @foreach(['H','I','S','A'] as $status)
                    <button @click="status='{{ $status }}'; if(!['I','S'].includes(status)) simpan({{ $item->id }},status,'')" :class="status==='{{ $status }}' ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-600'" class="h-9 w-9 rounded-xl text-xs font-black">{{ $status }}</button>
                    @endforeach
                </div>
            </div>
            <div x-show="status==='I'||status==='S'" x-cloak class="mt-2 flex gap-2">
                <input x-model="ket" placeholder="Keterangan singkat" class="min-w-0 flex-1 rounded-xl border-slate-200 px-3 py-2 text-sm">
                <button @click="simpan({{ $item->id }},status,ket)" class="rounded-xl bg-emerald-100 px-3 text-xs font-bold text-emerald-800">Simpan</button>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
@section('script')
<script>
function simpan(siswa,status,keterangan) {
    fetch('{{ route('absensi.simpan') }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
        body:JSON.stringify({siswa_id:siswa,tanggal:document.querySelector('[x-model="tanggal"]').value,status:status,keterangan:keterangan})
    }).then(r=>r.json()).then(()=>{this.tersimpan[siswa]=true;setTimeout(()=>this.tersimpan[siswa]=false,1800)});
}
</script>
@endsection
