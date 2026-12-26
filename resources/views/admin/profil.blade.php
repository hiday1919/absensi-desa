<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F3EF] min-h-screen flex flex-col items-center justify-center p-4 text-slate-800 antialiased">
    <div class="w-full max-w-md">
        <!-- Tombol Kembali -->
        <div class="mb-4">
            <a href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 py-2 px-3.5 rounded-xl text-xs font-semibold shadow-2xs transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>

        <!-- Kartu Form Profil Admin -->
        <div class="bg-white rounded-3xl shadow-md border border-slate-200 overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-800 to-emerald-700 px-6 py-5 text-white">
                <p class="text-[10px] font-bold uppercase tracking-widest text-amber-300">Keamanan & Akses</p>
                <h1 class="text-lg font-bold mt-0.5">Ubah Email & Password Admin</h1>
                <p class="text-xs text-emerald-100 mt-1">Perbarui kredensial login administrator aplikasi.</p>
            </div>

            <div class="p-6">
                @if (session('success'))
                    <div
                        class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor"
                            stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.profil.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Nama Admin -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 mb-1">Nama Admin</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                            required
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <!-- Email Login -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Email Login</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                            required
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <hr class="border-slate-100 my-2">

                    <!-- Password Saat Ini -->
                    <div>
                        <label for="current_password" class="block text-xs font-bold text-slate-700 mb-1">
                            Password Saat Ini <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="current_password" name="current_password" required
                                placeholder="Masukkan password lama untuk verifikasi"
                                class="w-full px-3.5 py-2.5 pr-10 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                            <button type="button" onclick="togglePass('current_password')"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 text-xs font-semibold">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <!-- Password Baru -->
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 mb-1">
                            Password Baru <span class="text-slate-400 font-normal">(Kosongkan jika tidak ingin
                                ganti)</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="Minimal 6 karakter"
                                class="w-full px-3.5 py-2.5 pr-10 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                            <button type="button" onclick="togglePass('password')"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 text-xs font-semibold">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <!-- Konfirmasi Password Baru -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">
                            Ulangi Password Baru
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="Ketik ulang password baru"
                                class="w-full px-3.5 py-2.5 pr-10 text-sm rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                            <button type="button" onclick="togglePass('password_confirmation')"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 text-xs font-semibold">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-emerald-700 hover:bg-emerald-800 active:scale-[0.99] text-white font-bold text-sm py-3 rounded-xl shadow-xs transition cursor-pointer mt-2">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePass(id) {
            const input = document.getElementById(id);
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>
</body>

</html>
