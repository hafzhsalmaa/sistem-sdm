<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk | SIE Manajemen SDM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="min-h-screen lg:grid lg:grid-cols-[1.05fr_0.95fr]">
        <section class="relative hidden overflow-hidden bg-brand-900 p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -right-28 -top-28 h-80 w-80 rounded-full bg-pink-300/20 blur-2xl"></div>
            <div class="absolute -bottom-32 left-20 h-96 w-96 rounded-full bg-sky-300/15 blur-3xl"></div>

            <div class="relative flex items-center gap-3">
                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-lg font-bold text-brand-800 shadow-lg">TS</div>
                <div>
                    <p class="font-semibold">CV Trio Sukses Mandiri</p>
                    <p class="text-sm text-pink-100/80">Sistem Informasi Eksekutif</p>
                </div>
            </div>

            <div class="relative max-w-xl">
                <span class="inline-flex rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-pink-100">
                    Manajemen SDM Terintegrasi
                </span>
                <h1 class="mt-6 text-5xl font-semibold leading-tight">Keputusan SDM yang lebih cepat dan terarah.</h1>
                <p class="mt-5 max-w-lg text-lg leading-8 text-pink-50/75">
                    Informasi strategis karyawan, performa, dan administrasi tersedia dalam satu dashboard yang ringkas.
                </p>
            </div>

            <p class="relative text-sm text-pink-100/60">&copy; {{ date('Y') }} CV Trio Sukses Mandiri</p>
        </section>

        <section class="flex min-h-screen items-center justify-center bg-white px-6 py-12 sm:px-12">
            <div class="w-full max-w-md">
                <div class="mb-10 flex items-center gap-3 lg:hidden">
                    <div class="grid h-11 w-11 place-items-center rounded-xl bg-brand-800 font-bold text-white">TS</div>
                    <div>
                        <p class="font-semibold text-slate-900">CV Trio Sukses Mandiri</p>
                        <p class="text-xs text-slate-500">Sistem Informasi Eksekutif</p>
                    </div>
                </div>

                <p class="text-sm font-semibold text-brand-700">Selamat datang kembali</p>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Masuk ke akun Anda</h2>
                <p class="mt-3 text-sm leading-6 text-slate-500">Gunakan akun perusahaan untuk mengakses dashboard sesuai hak akses.</p>

                <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Alamat email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                            class="form-input" placeholder="nama@triosukses.co.id">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label for="password" class="text-sm font-medium text-slate-700">Kata sandi</label>
                            <span class="text-xs text-slate-400">Minimal 8 karakter</span>
                        </div>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            class="form-input" placeholder="Masukkan kata sandi">
                    </div>

                    <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 accent-brand-700">
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit"
                        class="w-full rounded-xl bg-brand-800 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-brand-800/20 transition hover:bg-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-200">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="mt-8 rounded-2xl bg-slate-50 p-4 text-xs leading-5 text-slate-500">
                    <span class="font-semibold text-slate-700">Akun demo:</span>
                    pimpinan@triosukses.co.id, manajer.produksi@triosukses.co.id, atau hrd@triosukses.co.id. Kata sandi: <span class="font-semibold">password</span>.
                </div>
            </div>
        </section>
    </main>
</body>
</html>
