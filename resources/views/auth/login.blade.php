<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#047857">
    <link rel="manifest" href="/manifest.json">
    <title>Login · SimakRA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-b from-emerald-800 to-emerald-950 px-5 py-10 text-slate-800">
<div class="mx-auto max-w-md">
    <div class="mb-8 text-center text-white">
        <div class="text-4xl font-black">SimakRA</div>
        <div class="mt-2 text-sm text-emerald-100">Sistem Manajemen Kelas RA Nurul Yaqin</div>
    </div>
    <div class="rounded-[2rem] bg-white p-6 shadow-2xl">
        <h1 class="text-xl font-black text-emerald-900">Masuk ke SimakRA</h1>
        <p class="mt-1 text-sm text-slate-500">Gunakan akun guru atau administrator.</p>
        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div><label class="text-sm font-semibold">Email</label><input name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-2xl border-slate-200 px-4 py-3"></div>
            <div><label class="text-sm font-semibold">Password</label><input name="password" type="password" required class="mt-1 w-full rounded-2xl border-slate-200 px-4 py-3"></div>
            <label class="flex items-center gap-2 text-sm"><input name="ingat" type="checkbox" value="1" class="rounded text-emerald-700"> Ingat saya</label>
            @error('email')<div class="rounded-xl bg-red-50 px-3 py-2 text-sm text-red-700">{{ $message }}</div>@enderror
            <button class="w-full rounded-2xl bg-emerald-700 px-5 py-3.5 font-bold text-white shadow-lg shadow-emerald-800/20">Masuk</button>
        </form>
    </div>
</div>
</body>
</html>
