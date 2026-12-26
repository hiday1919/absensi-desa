<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - Absensi Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
        }
    </style>
</head>

<body
    class="bg-gradient-to-b from-[#F4FAF4] via-[#FAFDFA] to-[#EDF6EC] min-h-screen flex flex-col justify-between text-slate-800 antialiased overflow-x-hidden">
    @php
        $namaKantor = \App\Models\Pengaturan::first()?->nama_kantor ?? 'Kantor Balai Desa';
    @endphp

    <!-- Gelombang Hijau Dekoratif Bagian Atas -->
    <div class="w-full pointer-events-none select-none leading-none">
        <svg viewBox="0 0 400 76" class="w-full h-16 sm:h-20 block" preserveAspectRatio="none">
            <!-- Lapisan gelombang hijau muda kiri -->
            <path d="M0,0 L250,0 C180,26 115,34 0,74 Z" fill="#C7E8C3" />
            <!-- Gelombang hijau segar kanan -->
            <path d="M195,0 L400,0 L400,26 C335,34 265,20 195,0 Z" fill="#77BF70" />
            <!-- Gelombang hijau tua utama kiri atas -->
            <path d="M0,0 L215,0 C150,24 85,22 0,56 Z" fill="#136E37" />
        </svg>
    </div>

    <!-- Konten Utama Tengah -->
    <main class="w-full max-w-sm mx-auto px-6 -mt-3 sm:-mt-4 flex-1 flex flex-col justify-center">
        <!-- Logo Bulat Balai Desa + Bingkai Emas + Centang Hijau -->
        <div class="flex justify-center">
            <svg viewBox="0 0 140 140" class="w-24 h-24 sm:w-28 sm:h-28 drop-shadow-sm">
                <defs>
                    <clipPath id="badgeClip">
                        <circle cx="68" cy="68" r="51" />
                    </clipPath>
                </defs>

                <!-- Lingkaran Latar & Bingkai Emas -->
                <circle cx="68" cy="68" r="54" fill="#F2F9F1" stroke="#E5B53A" stroke-width="5.5" />

                <g clip-path="url(#badgeClip)">
                    <!-- Bukit & Rumput Bawah -->
                    <path d="M14,95 Q45,86 76,94 T124,91 L124,124 L14,124 Z" fill="#63B35B" />
                    <path d="M14,104 Q58,96 124,104 L124,124 L14,124 Z" fill="#479942" />

                    <!-- Pepohonan Kiri Balai Desa -->
                    <circle cx="33" cy="86" r="10" fill="#2A8547" />
                    <circle cx="25" cy="91" r="7.5" fill="#3B9B56" />

                    <!-- Gedung Balai Desa -->
                    <rect x="44" y="62" width="48" height="34" fill="#FFFFFF" />
                    <!-- Atap Limasan / Pendopo -->
                    <polygon points="68,35 35,60 101,60" fill="#136F38" />
                    <polygon points="68,35 51,49 85,49" fill="#0E562B" />
                    <rect x="38" y="59" width="60" height="4" rx="1.5" fill="#1C8244" />
                    <circle cx="68" cy="33" r="2.5" fill="#136F38" />

                    <!-- Pilar, Pintu & Jendela -->
                    <rect x="47" y="63" width="4" height="33" fill="#1E7E43" />
                    <rect x="85" y="63" width="4" height="33" fill="#1E7E43" />
                    <rect x="61" y="71" width="14" height="25" rx="1" fill="#116935" />
                    <rect x="53" y="73" width="5" height="9" rx="0.5" fill="#499B44" />
                    <rect x="78" y="73" width="5" height="9" rx="0.5" fill="#499B44" />
                </g>

                <!-- Lencana Centang Hijau Kanan Bawah -->
                <circle cx="104" cy="102" r="20" fill="#116935" stroke="#FFFFFF" stroke-width="4" />
                <path d="M95,102.5 L101,108.5 L114,95.5" fill="none" stroke="#FFFFFF" stroke-width="4.2"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>

        <!-- Judul, Nama Desa & Slogan -->
        <div class="text-center mt-2 space-y-0.5">
            <h1 class="text-2xl font-extrabold text-[#0F381E] tracking-tight">
                Absensi Desa
            </h1>
            <p class="text-base font-semibold text-[#164A29]">
                {{ $namaKantor }}
            </p>
            <p class="text-xs italic text-slate-600 pt-1">
                &mdash; Hadir, Melayani, Membangun Desa &mdash;
            </p>
        </div>

        <!-- Pesan Error Validasi -->
        @if ($errors->any())
            <div
                class="mt-3 bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded-full text-xs font-medium text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form Login (Action & Device ID Tetap Sama Persis) -->
        <form action="/login" method="POST" class="mt-4 space-y-3">
            @csrf
            <input type="hidden" name="device_id" id="device_id">

            <!-- Input Email Pegawai -->
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center text-[#244B34]">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.87 0-7.5 1.94-7.5 4.5v.75a.75.75 0 0 0 .75.75h13.5a.75.75 0 0 0 .75-.75v-.75c0-2.56-3.63-4.5-7.5-4.5Z" />
                    </svg>
                </span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="Email Pegawai (nama@desa.id)"
                    class="w-full bg-white/95 border border-slate-300/90 rounded-full pl-11 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#137338]/30 focus:border-[#137338] transition">
            </div>

            <!-- Input Password -->
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center text-[#244B34]">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M12 2.25a4.5 4.5 0 0 0-4.5 4.5v2.25H6.75A2.25 2.25 0 0 0 4.5 11.25v7.5A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25v-7.5A2.25 2.25 0 0 0 17.25 9H16.5V6.75a4.5 4.5 0 0 0-4.5-4.5Zm-3 6.75V6.75a3 3 0 1 1 6 0V9H9Zm3 4.5a1.25 1.25 0 0 0-.625 2.333V17.25a.625.625 0 1 0 1.25 0v-1.417A1.25 1.25 0 0 0 12 13.5Z"
                            clip-rule="evenodd" />
                    </svg>
                </span>
                <input type="password" name="password" id="password" required placeholder="Password"
                    class="w-full bg-white/95 border border-slate-300/90 rounded-full pl-11 pr-11 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#137338]/30 focus:border-[#137338] transition">
                <button type="button" onclick="togglePassword()" aria-label="Lihat atau sembunyikan password"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-[#137338]">
                    <!-- Ikon Mata Tertutup (Default) -->
                    <svg id="icon-eye-off" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                    <!-- Ikon Mata Terbuka -->
                    <svg id="icon-eye-on" class="w-4 h-4 hidden" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </button>
            </div>

            <!-- Tombol Masuk -->
            <div class="pt-1">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-[#137338] to-[#1A8643] hover:from-[#0F5D2D] hover:to-[#137338] active:scale-[0.99] text-white font-bold py-2.5 rounded-full text-base shadow-md shadow-emerald-900/15 flex items-center justify-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    <span>Masuk</span>
                </button>
            </div>
        </form>

        <!-- Keterangan Keamanan -->
        <p class="text-center text-[11px] text-slate-600 mt-3">
            &bull; Dilindungi Validasi GPS &amp; Kunci Perangkat
        </p>
    </main>

    <!-- Ilustrasi Lanskap Pedesaan & Sawah Bagian Bawah -->
    <div class="w-full pointer-events-none select-none leading-none mt-2">
        <svg viewBox="0 0 400 105" class="w-full h-24 sm:h-28 block" preserveAspectRatio="xMidYMax slice">
            <!-- Bukit Lembut Kejauhan -->
            <path d="M0,62 Q75,34 160,55 T315,44 T400,52 L400,105 L0,105 Z" fill="#DCECD8" />
            <path d="M0,70 Q115,48 220,65 T400,56 L400,105 L0,105 Z" fill="#C4E1BF" />

            <!-- Dua Pohon Ramping Kiri -->
            <rect x="27" y="52" width="3" height="24" fill="#236B3B" />
            <ellipse cx="28.5" cy="42" rx="10.5" ry="17" fill="#499E44" />
            <ellipse cx="26" cy="40" rx="5.5" ry="13" fill="#5CB256" />

            <rect x="54" y="58" width="2.5" height="20" fill="#236B3B" />
            <ellipse cx="55.2" cy="50" rx="8.5" ry="13.5" fill="#3D8E3B" />

            <!-- Rumah Desa Kiri -->
            <rect x="86" y="62" width="42" height="14" fill="#E9F2E4" />
            <polygon points="107,51 82,63 132,63" fill="#1D753E" />
            <rect x="93" y="66" width="5" height="5" fill="#2A8547" />
            <rect x="102" y="66" width="5" height="5" fill="#2A8547" />
            <rect x="114" y="65" width="6" height="11" fill="#155D30" />

            <!-- Rumah Desa Tengah-Kanan -->
            <rect x="216" y="60" width="44" height="15" fill="#EDF5E8" />
            <polygon points="238,49 212,61 264,61" fill="#1D753E" />
            <rect x="235" y="64" width="6" height="11" fill="#155D30" />
            <rect x="223" y="65" width="5" height="5" fill="#2A8547" />
            <rect x="248" y="65" width="5" height="5" fill="#2A8547" />

            <!-- Pohon Rindang Kanan -->
            <path d="M306,77 L306,53 M306,61 L298,53 M306,59 L314,52" stroke="#1E5E34" stroke-width="3.5"
                stroke-linecap="round" />
            <ellipse cx="306" cy="43" rx="21" ry="14" fill="#287D41" />
            <ellipse cx="297" cy="46" rx="12.5" ry="9.5" fill="#3B964E" />
            <ellipse cx="315" cy="46" rx="11.5" ry="9.5" fill="#1F6C36" />

            <!-- Rumah Kecil Ujung Kanan -->
            <rect x="354" y="64" width="28" height="11" fill="#E6F0E0" />
            <polygon points="368,56 351,65 385,65" fill="#247E44" />
            <rect x="365" y="67" width="5" height="8" fill="#155D30" />

            <!-- Hamparan Persawahan Hijau -->
            <path d="M0,73 Q145,67 285,73 T400,71 L400,105 L0,105 Z" fill="#7AC356" />
            <path d="M0,80 Q155,73 400,81 L400,105 L0,105 Z" fill="#67B246" />
            <path d="M0,88 Q185,81 400,90 L400,105 L0,105 Z" fill="#55A038" />
            <path d="M0,96 Q205,90 400,97 L400,105 L0,105 Z" fill="#468F2D" />

            <!-- Garis Petak Sawah -->
            <path d="M65,74 L35,105 M145,73 L130,105 M230,73 L245,105 M315,73 L345,105" stroke="#8ED16A"
                stroke-width="1.5" opacity="0.65" />
        </svg>
    </div>

    <script>
        // Kunci Perangkat (Identik 100% dengan versi stabil agar tidak memantul)
        let deviceId = localStorage.getItem('desa_device_id');
        if (!deviceId) {
            deviceId = (typeof crypto !== 'undefined' && crypto.randomUUID) ?
                crypto.randomUUID() :
                'DEV-' + Date.now() + '-' + Math.random().toString(36).substring(2, 10);
            localStorage.setItem('desa_device_id', deviceId);
        }
        document.getElementById('device_id').value = deviceId;

        // Tampilkan / Sembunyikan Password
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeOff = document.getElementById('icon-eye-off');
            const eyeOn = document.getElementById('icon-eye-on');
            if (input.type === 'password') {
                input.type = 'text';
                eyeOff.classList.add('hidden');
                eyeOn.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOff.classList.remove('hidden');
                eyeOn.classList.add('hidden');
            }
        }
    </script>
</body>

</html>
