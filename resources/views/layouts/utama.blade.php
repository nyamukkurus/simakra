<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#047857">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" href="/icon.svg" type="image/svg+xml">
    <title>@yield('title', 'SimakRA')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7faf7] text-slate-800 antialiased">
@php
use App\Support\KelasAktif;
$kelasAktif = KelasAktif::ambil(request());
$pilihanKelas = auth()->user()->peran === 'admin'
    ? \App\Models\Kelas::with('waliKelas')->orderBy('nama_kelas')->get()
    : auth()->user()->kelas()->with('waliKelas')->orderBy('nama_kelas')->get();
@endphp
<aside class="fixed inset-y-0 left-0 hidden w-72 bg-emerald-900 text-white lg:flex lg:flex-col">
    <div class="px-7 py-6">
        <div class="text-2xl font-black tracking-tight">SimakRA</div>
        <div class="mt-1 text-xs text-emerald-200">Sistem Manajemen Kelas RA Nurul Yaqin</div>
    </div>
    <nav class="flex-1 space-y-2 px-4">
        <a href="{{ route('beranda') }}" class="flex rounded-2xl px-4 py-3 hover:bg-emerald-800">Beranda</a>
        <a href="{{ route('absensi.index') }}" class="flex rounded-2xl px-4 py-3 hover:bg-emerald-800">Absen</a>
        <a href="{{ route('nilai.index') }}" class="flex rounded-2xl px-4 py-3 hover:bg-emerald-800">Nilai</a>
        <a href="{{ route('rapor.index') }}" class="flex rounded-2xl px-4 py-3 hover:bg-emerald-800">Rapor</a>
        <a href="{{ route('kelas.index') }}" class="flex rounded-2xl px-4 py-3 hover:bg-emerald-800">Kelas</a>
    </nav>
    <div class="border-t border-emerald-700 p-5">
        <div class="text-sm font-bold">{{ auth()->user()->nama_lengkap }}</div>
        <div class="text-xs text-emerald-200">{{ auth()->user()->peran === 'admin' ? 'Administrator' : 'Wali Kelas' }}</div>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf<button class="text-sm text-emerald-100">Keluar</button></form>
    </div>
</aside>
<div class="lg:ml-72">
    <header class="sticky top-0 z-30 border-b border-emerald-100 bg-white/95 px-4 py-3 backdrop-blur lg:px-8">
        <div class="mx-auto flex max-w-6xl items-center justify-between">
            <div>
                <div class="text-sm font-black text-emerald-800">RA Nurul Yaqin</div>
                <div class="text-xs text-slate-500">{{ $kelasAktif?->nama_kelas ?? 'Belum ada kelas' }} · {{ auth()->user()->nama_lengkap }}</div>
            </div>
            @if($pilihanKelas->count() > 1)
            <form method="GET" action="{{ route('beranda') }}">
                <select onchange="window.location.href='{{ url('/kelas/pilih') }}/'+this.value" class="rounded-xl border-emerald-200 bg-emerald-50 px-3 py-2 text-xs">
                    @foreach($pilihanKelas as $pilihan)
                    <option value="{{ $pilihan->id }}" @selected($kelasAktif?->id === $pilihan->id)>{{ $pilihan->nama_kelas }}</option>
                    @endforeach
                </select>
            </form>
            @endif
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-4 pb-28 pt-5 lg:px-8 lg:pb-10">
        @if(session('berhasil'))<div class="mb-4 rounded-2xl bg-emerald-100 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('berhasil') }}</div>@endif
        @yield('content')
    </main>
</div>
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-emerald-100 bg-white px-2 pb-[max(.5rem,env(safe-area-inset-bottom))] pt-2 shadow-[0_-8px_30px_rgba(0,0,0,.06)] lg:hidden">
    <div class="grid grid-cols-5 text-center text-[10px] font-semibold text-slate-500">
        <a href="{{ route('beranda') }}" class="py-2">Beranda</a>
        <a href="{{ route('absensi.index') }}" class="py-2">Absen</a>
        <a href="{{ route('nilai.index') }}" class="py-2">Nilai</a>
        <a href="{{ route('rapor.index') }}" class="py-2">Rapor</a>
        <a href="{{ route('kelas.index') }}" class="py-2">Kelas</a>
    </div>
</nav>
<script>
if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js');
</script>
@yield('script')
</body>
</html>
