<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F3EF] min-h-screen text-slate-800 pb-24 antialiased">
    <!-- Navbar -->
    <nav class="bg-emerald-700 text-white px-4 sm:px-6 py-4 flex justify-between items-center shadow sticky top-0 z-10">
        <div>
            <span class="font-bold text-base sm:text-lg block leading-tight">Admin Absensi Desa</span>
            <span class="text-[11px] text-emerald-100">{{ $pengaturan->nama_kantor }}</span>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.profil.edit') }}"
                class="inline-flex items-center gap-1.5 bg-white/15 hover:bg-white/25 border border-white/20 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                <span>Akun</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button
                    class="bg-emerald-800 hover:bg-emerald-900 px-3.5 py-1.5 rounded-lg text-xs font-medium transition">
                    Keluar
                </button>
            </form>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto p-4 sm:p-6 space-y-5 sm:space-y-6">
        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs sm:text-sm">
                {{ $errors->first() }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded-xl text-[11px] font-medium">
                {{ session('error') }}
            </div>
        @endif

        <section data-tab="rekap" class="space-y-4">
            <!-- 4. Rekap Kehadiran Pegawai -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-xs border border-slate-200/80">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                    <h2 class="font-bold text-sm sm:text-base text-slate-800">Rekap Kehadiran</h2>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                            <label class="text-slate-600 font-medium">Tanggal:</label>
                            <input type="date" name="tanggal" value="{{ $tanggal }}"
                                onchange="this.form.submit()"
                                class="border border-slate-300 rounded-lg px-3 py-1.5 bg-white">
                        </form>
                        <a href="{{ route('admin.rekap.export', ['mode' => 'harian', 'tanggal' => $tanggal]) }}"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg font-medium transition">
                            Excel Harian
                        </a>
                        <a href="{{ route('admin.rekap.export', ['mode' => 'bulanan', 'tanggal' => $tanggal]) }}"
                            class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded-lg font-medium transition">
                            Excel Bulanan
                        </a>
                    </div>
                </div>

                @php
                    $hadir = $absensis->count();
                    $sudahPulang = $absensis->filter(fn($a) => $a->jam_pulang)->count();
                    $belum = max($pegawais->count() - $hadir, 0);
                @endphp
                <div class="grid grid-cols-3 gap-2 mb-4 text-center">
                    <div class="rounded-xl bg-emerald-50 text-emerald-800 py-2.5">
                        <span class="block text-xl font-bold">{{ $hadir }}</span>
                        <span class="text-[11px]">Hadir</span>
                    </div>
                    <div class="rounded-xl bg-blue-50 text-blue-800 py-2.5">
                        <span class="block text-xl font-bold">{{ $sudahPulang }}</span>
                        <span class="text-[11px]">Sudah pulang</span>
                    </div>
                    <div class="rounded-xl bg-amber-50 text-amber-800 py-2.5">
                        <span class="block text-xl font-bold">{{ $belum }}</span>
                        <span class="text-[11px]">Belum absen</span>
                    </div>
                </div>

                <!-- Tampilan Kartu Rekap (Khusus Layar HP) -->
                <div class="space-y-3 md:hidden">
                    @forelse ($absensis as $a)
                        <div class="border border-slate-200 rounded-xl p-3.5 bg-slate-50/60 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="font-bold text-sm text-slate-800">{{ $a->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $a->user->jabatan }}</p>
                                </div>
                                @if ($a->jam_masuk && $a->jam_pulang)
                                    <span
                                        class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full text-[11px] font-semibold">Lengkap</span>
                                @else
                                    <span
                                        class="bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full text-[11px] font-semibold">Masuk</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200/80 text-xs">
                                <div class="bg-white p-2 rounded-lg border border-slate-200/70">
                                    <span class="text-[11px] text-slate-400 block">Jam Masuk</span>
                                    <span class="font-bold text-slate-800">{{ $a->jam_masuk ?? '-' }}</span>
                                    @if ($a->jarak_masuk !== null)
                                        <span class="text-[11px] text-slate-500">({{ $a->jarak_masuk }}m)</span>
                                    @endif
                                </div>
                                <div class="bg-white p-2 rounded-lg border border-slate-200/70">
                                    <span class="text-[11px] text-slate-400 block">Jam Pulang</span>
                                    <span class="font-bold text-slate-800">{{ $a->jam_pulang ?? '-' }}</span>
                                    @if ($a->jarak_pulang !== null)
                                        <span class="text-[11px] text-slate-500">({{ $a->jarak_pulang }}m)</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-xs text-slate-500 py-4">Belum ada data absensi pada tanggal ini.</p>
                    @endforelse
                </div>

                <!-- Tampilan Tabel Rekap (Khusus Laptop / Desktop) -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-slate-50 text-xs text-slate-600">
                                <th class="p-3">Pegawai</th>
                                <th class="p-3">Jam Masuk</th>
                                <th class="p-3">Jam Pulang</th>
                                <th class="p-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($absensis as $a)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="p-3">
                                        <div class="font-semibold text-slate-800">{{ $a->user->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $a->user->jabatan }}</div>
                                    </td>
                                    <td class="p-3 text-xs">
                                        <span class="font-bold text-slate-800">{{ $a->jam_masuk ?? '-' }}</span>
                                        @if ($a->jarak_masuk !== null)
                                            <span class="text-slate-500">({{ $a->jarak_masuk }}m)</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-xs">
                                        <span class="font-bold text-slate-800">{{ $a->jam_pulang ?? '-' }}</span>
                                        @if ($a->jarak_pulang !== null)
                                            <span class="text-slate-500">({{ $a->jarak_pulang }}m)</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-xs">
                                        @if ($a->jam_masuk && $a->jam_pulang)
                                            <span
                                                class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full font-medium">Lengkap</span>
                                        @else
                                            <span
                                                class="bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full font-medium">Masuk</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-4 text-center text-xs text-slate-500">Belum ada data
                                        absensi pada tanggal ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section data-tab="pegawai" class="space-y-4">
            <!-- 2. Tambah Pegawai -->
            <details class="bg-white p-4 sm:p-5 rounded-2xl shadow-xs border border-slate-200/80"
                @if ($errors->any() && old('_method') !== 'PUT') open @endif>
                <summary class="font-bold text-sm sm:text-base text-blue-700 cursor-pointer">+ Tambah Pegawai Baru
                </summary>
                <form action="{{ route('admin.pegawai.store') }}" method="POST" class="space-y-3 text-sm mt-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Nama lengkap pegawai" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan') }}"
                            placeholder="Contoh: Kaur Keuangan" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Email Login</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="nama@desa.id" required
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Password</label>
                            <div class="flex gap-2">
                                <input type="text" name="password" id="tambah-password" minlength="6" required
                                    placeholder="Minimal 6 karakter" autocomplete="off"
                                    class="flex-1 min-w-0 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <button type="button" onclick="acakPassword()"
                                    class="shrink-0 bg-slate-100 border border-slate-300 rounded-lg px-3 text-xs font-semibold">Acak</button>
                            </div>
                        </div>
                    </div>
                    <div class="pt-1">
                        <button type="submit"
                            class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                            + Tambah Pegawai
                        </button>
                    </div>
                </form>
            </details>

            <!-- 3. Daftar Perangkat Desa & Kunci HP -->
            <div class="space-y-3">
                <div class="flex items-center justify-between px-1">
                    <h2 class="font-bold text-sm sm:text-base text-slate-800">Daftar Pegawai</h2>
                    <span
                        class="shrink-0 whitespace-nowrap text-[11px] bg-white border border-slate-200 text-slate-600 px-2.5 py-0.5 rounded-full font-medium">
                        {{ $pegawais->count() }} Pegawai
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    @forelse ($pegawais as $p)
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-2xs">
                            <!-- Header Kartu: Nama, Jabatan & Lencana Status -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="font-bold text-base text-slate-900 leading-snug truncate">
                                        {{ $p->name }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5 truncate">
                                        {{ $p->jabatan }}
                                    </p>
                                </div>

                                @if ($p->device_id)
                                    <span
                                        class="shrink-0 bg-emerald-100/90 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Terkunci
                                    </span>
                                @else
                                    <span
                                        class="shrink-0 bg-amber-100/90 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Belum Login
                                    </span>
                                @endif
                            </div>

                            <!-- Garis Pemisah Tipis -->
                            <div class="border-t border-slate-100 my-3.5"></div>

                            <!-- 4 Tombol Aksi Kotak Sejajar -->
                            <div class="grid grid-cols-4 gap-2">
                                <!-- Cetak QR -->
                                <a href="{{ route('admin.pegawai.qr', $p->id) }}"
                                    class="w-full rounded-xl border border-slate-200/90 bg-white hover:bg-slate-50 active:scale-[0.98] py-2.5 px-1 flex flex-col items-center justify-center gap-1.5 text-slate-800 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" />
                                    </svg>
                                    <span class="text-[11px] font-medium leading-tight text-center">Cetak QR</span>
                                </a>

                                <!-- Edit -->
                                <button type="button" onclick="bukaModalEdit(this)" data-id="{{ $p->id }}"
                                    data-name="{{ $p->name }}" data-jabatan="{{ $p->jabatan }}"
                                    data-email="{{ $p->email }}" data-locked="{{ $p->device_id ? '1' : '0' }}"
                                    class="w-full rounded-xl border border-slate-200/90 bg-white hover:bg-slate-50 active:scale-[0.98] py-2.5 px-1 flex flex-col items-center justify-center gap-1.5 text-slate-800 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                    <span class="text-[11px] font-medium leading-tight text-center">Edit</span>
                                </button>

                                <!-- Reset HP -->
                                @if ($p->device_id)
                                    <form action="{{ route('admin.pegawai.reset', $p->id) }}" method="POST"
                                        class="w-full" data-name="{{ $p->name }}"
                                        onsubmit="return confirm('Reset kunci HP ' + this.dataset.name + '?')">
                                        @csrf
                                        <button type="submit"
                                            class="w-full h-full rounded-xl border border-slate-200/90 bg-white hover:bg-slate-50 active:scale-[0.98] py-2.5 px-1 flex flex-col items-center justify-center gap-1.5 text-slate-800 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                            </svg>
                                            <span class="text-[11px] font-medium leading-tight text-center">Reset
                                                HP</span>
                                        </button>
                                    </form>
                                @else
                                    <button type="button" disabled title="Perangkat belum login"
                                        class="w-full rounded-xl border border-slate-200/70 bg-slate-50/70 py-2.5 px-1 flex flex-col items-center justify-center gap-1.5 text-slate-400 opacity-55 cursor-not-allowed">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                        </svg>
                                        <span class="text-[11px] font-medium leading-tight text-center">Reset HP</span>
                                    </button>
                                @endif

                                <!-- Hapus -->
                                <form action="{{ route('admin.pegawai.destroy', $p->id) }}" method="POST"
                                    data-name="{{ $p->name }}"
                                    onsubmit="return confirm('Hapus pegawai ' + this.dataset.name + '?')"
                                    class="w-full">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="w-full h-full rounded-xl border border-slate-200/90 bg-white hover:bg-red-50/60 active:scale-[0.98] py-2.5 px-1 flex flex-col items-center justify-center gap-1.5 text-red-600 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                        <span class="text-[11px] font-medium leading-tight text-center">Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div
                            class="col-span-full bg-white rounded-2xl border border-slate-200/80 p-6 text-center text-xs text-slate-500">
                            Belum ada data pegawai.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section data-tab="pengaturan">
            <!-- 1. Pengaturan Koordinat Kantor -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-xs border border-slate-200/80">
                <h2 class="font-bold text-sm sm:text-base mb-3.5 text-slate-800">Lokasi & Radius Kantor</h2>
                <form action="{{ route('admin.pengaturan') }}" method="POST" class="space-y-3 text-sm">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nama Kantor</label>
                        <input type="text" name="nama_kantor" value="{{ $pengaturan->nama_kantor }}" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Latitude</label>
                            <input type="text" id="lat" name="latitude"
                                value="{{ $pengaturan->latitude }}" required
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Longitude</label>
                            <input type="text" id="lng" name="longitude"
                                value="{{ $pengaturan->longitude }}" required
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Batas Radius Absen (Meter)</label>
                        <input type="number" name="radius_meter" value="{{ $pengaturan->radius_meter }}" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <button type="button" onclick="ambilLokasi()"
                            class="flex-1 sm:flex-none bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-800 px-3.5 py-2 rounded-lg text-xs font-semibold transition">
                            Ambil Lokasi Saya
                        </button>
                        <button type="submit"
                            class="flex-1 sm:flex-none bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                            Simpan Lokasi
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <!-- Menu Bawah -->
    <nav class="fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 grid grid-cols-3">
        <button type="button" data-menu="rekap" onclick="pilihTab('rekap')"
            class="py-4 text-xs border-t-2">Rekap</button>
        <button type="button" data-menu="pegawai" onclick="pilihTab('pegawai')"
            class="py-4 text-xs border-t-2">Pegawai</button>
        <button type="button" data-menu="pengaturan" onclick="pilihTab('pengaturan')"
            class="py-4 text-xs border-t-2">Pengaturan</button>
    </nav>

    <!-- Modal Edit Perangkat Desa -->
    <div id="modal-edit-pegawai" onclick="if(event.target === this) tutupModalEdit()"
        class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Edit Perangkat Desa</h3>
                    <p class="text-xs text-slate-500">Ubah profil, akun login, atau status kunci HP</p>
                </div>
                <button type="button" onclick="tutupModalEdit()"
                    class="text-slate-400 hover:text-slate-600 text-xl font-bold leading-none px-2">
                    &times;
                </button>
            </div>

            <form id="form-edit-pegawai" method="POST" action="" class="p-5 space-y-3.5 text-sm">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="edit-name" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Jabatan</label>
                    <input type="text" name="jabatan" id="edit-jabatan" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Email Login</label>
                    <input type="email" name="email" id="edit-email" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Password Baru <span class="text-slate-400 font-normal">(Kosongkan jika tidak diubah)</span>
                    </label>
                    <input type="text" name="password" id="edit-password" minlength="6"
                        placeholder="Minimal 6 karakter"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <!-- Status Kunci HP & Opsi Reset -->
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-slate-600">Status Perangkat HP:</span>
                        <span id="edit-status-badge"></span>
                    </div>

                    <label id="box-reset-device"
                        class="hidden flex items-start gap-2.5 pt-2 border-t border-slate-200 cursor-pointer">
                        <input type="checkbox" name="reset_device" value="1" id="edit-reset-device"
                            class="mt-0.5 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs text-amber-800">
                            <strong class="block">Reset Kunci HP Sekarang</strong>
                            Centang jika pegawai berganti HP agar bisa login ulang di perangkat baru.
                        </span>
                    </label>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="tutupModalEdit()"
                        class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-xs font-semibold text-white transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function pilihTab(nama) {
            document.querySelectorAll('[data-tab]').forEach(el => el.classList.toggle('hidden', el.dataset.tab !== nama));
            document.querySelectorAll('[data-menu]').forEach(el => {
                const aktif = el.dataset.menu === nama;
                ['text-emerald-700', 'font-bold', 'border-emerald-700'].forEach(c => el.classList.toggle(c, aktif));
                ['text-slate-500', 'border-transparent'].forEach(c => el.classList.toggle(c, !aktif));
            });
            try {
                sessionStorage.setItem('tabAdmin', nama);
            } catch (e) {}
            window.scrollTo(0, 0);
        }

        let tabAwal = 'rekap';
        try {
            tabAwal = sessionStorage.getItem('tabAdmin') || 'rekap';
        } catch (e) {}
        pilihTab(tabAwal);

        function acakPassword() {
            const huruf = 'abcdefghjkmnpqrstuvwxyz23456789';
            const acak = crypto.getRandomValues(new Uint32Array(8));
            document.getElementById('tambah-password').value = Array.from(acak, n => huruf[n % huruf.length]).join('');
        }

        function ambilLokasi() {
            if (!navigator.geolocation) return alert('Browser tidak mendukung GPS.');
            navigator.geolocation.getCurrentPosition(
                pos => {
                    document.getElementById('lat').value = pos.coords.latitude;
                    document.getElementById('lng').value = pos.coords.longitude;
                    alert(`Koordinat terkunci (Akurasi: ±${Math.round(pos.coords.accuracy)}m). Klik Simpan Lokasi.`);
                },
                () => alert('Gagal mengambil lokasi. Pastikan izin lokasi browser aktif.'), {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        function bukaModalEdit(btn) {
            document.getElementById('form-edit-pegawai').action = '/admin/pegawai/' + btn.dataset.id;
            document.getElementById('edit-name').value = btn.dataset.name;
            document.getElementById('edit-jabatan').value = btn.dataset.jabatan;
            document.getElementById('edit-email').value = btn.dataset.email;
            document.getElementById('edit-password').value = '';

            const badge = document.getElementById('edit-status-badge');
            const boxReset = document.getElementById('box-reset-device');
            const checkReset = document.getElementById('edit-reset-device');
            checkReset.checked = false;

            if (btn.dataset.locked === '1') {
                badge.className = 'bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full font-semibold';
                badge.textContent = 'Terkunci di HP';
                boxReset.classList.remove('hidden');
            } else {
                badge.className = 'bg-amber-100 text-amber-700 px-2.5 py-0.5 rounded-full font-semibold';
                badge.textContent = 'Belum Login';
                boxReset.classList.add('hidden');
            }

            document.getElementById('modal-edit-pegawai').classList.remove('hidden');
        }

        function tutupModalEdit() {
            document.getElementById('modal-edit-pegawai').classList.add('hidden');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutupModalEdit();
        });
    </script>
</body>

</html>
