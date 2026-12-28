<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu QR - {{ $user->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        .btn-anim {
            position: relative;
            overflow: hidden;
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.2s ease;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        .btn-anim:active {
            transform: scale(0.92);
        }

        .ripple-circle {
            position: absolute;
            border-radius: 50%;
            transform: scale(0);
            animation: rippleWave 0.55s ease-out forwards;
            background-color: rgba(255, 255, 255, 0.45);
            pointer-events: none;
        }

        .ripple-dark {
            background-color: rgba(15, 23, 42, 0.12);
        }

        @keyframes rippleWave {
            to {
                transform: scale(3.2);
                opacity: 0;
            }
        }

        @keyframes popCheck {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }

            70% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .animate-pop-check {
            animation: popCheck 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .kartu-qr {
                box-shadow: none !important;
                border: 2px solid #047857 !important;
                margin: 0 auto !important;
            }
        }
    </style>
</head>

<body class="bg-[#F4F3EF] min-h-screen flex flex-col items-center justify-center p-4 text-slate-800 antialiased">
    @php
        $namaKantor = \App\Models\Pengaturan::first()?->nama_kantor ?? 'Kantor Balai Desa';
    @endphp

    <!-- Bar Tombol Navigasi & Aksi -->
    <div class="no-print w-full max-w-xs grid grid-cols-3 gap-2 mb-4">
        <button type="button" onclick="aksiKembali(event)"
            class="btn-anim bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 py-2.5 px-2 rounded-xl text-xs font-semibold flex items-center justify-center gap-1 shadow-2xs">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Kembali</span>
        </button>

        <button type="button" id="btn-download" onclick="aksiDownload(event)"
            class="btn-anim bg-sky-600 hover:bg-sky-700 text-white py-2.5 px-2 rounded-xl text-xs font-semibold flex items-center justify-center gap-1 shadow-2xs">
            <svg id="icon-dl-default" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor"
                stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            <svg id="icon-dl-spin" class="w-3.5 h-3.5 shrink-0 hidden animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <svg id="icon-dl-done" class="w-3.5 h-3.5 shrink-0 hidden animate-pop-check" fill="none"
                stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
            <span id="text-download">Download</span>
        </button>

        <button type="button" onclick="aksiCetak(event)"
            class="btn-anim bg-emerald-700 hover:bg-emerald-800 text-white py-2.5 px-2 rounded-xl text-xs font-semibold flex items-center justify-center gap-1 shadow-2xs">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
            </svg>
            <span>Cetak</span>
        </button>
    </div>

    <!-- Kartu ID QR Pegawai -->
    <div
        class="kartu-qr w-full max-w-xs bg-white rounded-3xl shadow-md border border-slate-200 overflow-hidden text-center">
        <div class="bg-gradient-to-r from-emerald-800 to-emerald-700 px-5 py-4 text-white">
            <p class="text-[10px] font-bold uppercase tracking-widest text-amber-300">Kartu Absensi Digital</p>
            <h1 class="text-sm font-bold mt-0.5 truncate">{{ $namaKantor }}</h1>
        </div>

        <div class="p-6 flex flex-col items-center">
            <div class="p-3 bg-white rounded-2xl border-2 border-emerald-600/30 shadow-2xs">
                <div id="qrcode" class="flex items-center justify-center"></div>
            </div>

            <div class="mt-4 space-y-0.5 w-full">
                <h2 class="text-lg font-extrabold text-slate-900 leading-tight">{{ $user->name }}</h2>
                <p class="text-xs font-semibold text-emerald-700">{{ $user->jabatan }}</p>
                <p class="text-[11px] text-slate-400 pt-1">{{ $user->email }}</p>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 w-full">
                <p class="text-[10px] text-slate-500 leading-relaxed">
                    Arahkan kamera aplikasi <strong>Absensi Desa</strong> ke kode QR ini saat berada di area kantor.
                </p>
            </div>
        </div>
    </div>

    <script>
        const qrContainer = document.getElementById("qrcode");
        new QRCode(qrContainer, {
            text: @json($user->qr_token),
            width: 200,
            height: 200,
            colorDark: "#0f172a",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });

        function isAplikasiApk() {
            const adaCapacitor = typeof window.Capacitor !== "undefined" &&
                (!window.Capacitor.isNativePlatform || window.Capacitor.isNativePlatform());
            const adaWebView = /Android/i.test(navigator.userAgent) && /; wv\)/i.test(navigator.userAgent);
            return adaCapacitor || adaWebView;
        }

        function buatRipple(event, dark = false) {
            const btn = event.currentTarget;
            const rect = btn.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const circle = document.createElement("span");
            circle.style.width = circle.style.height = `${size}px`;
            circle.style.left = `${event.clientX - rect.left - size / 2}px`;
            circle.style.top = `${event.clientY - rect.top - size / 2}px`;
            circle.className = dark ? "ripple-circle ripple-dark" : "ripple-circle";
            btn.appendChild(circle);
            setTimeout(() => circle.remove(), 600);
        }

        function aksiKembali(event) {
            buatRipple(event, true);
            setTimeout(() => {
                window.location.href = "{{ route('admin.dashboard') }}";
            }, 180);
        }

        function setStatusTombol(mode) {
            const btn = document.getElementById("btn-download");
            const iconDefault = document.getElementById("icon-dl-default");
            const iconSpin = document.getElementById("icon-dl-spin");
            const iconDone = document.getElementById("icon-dl-done");
            const textDl = document.getElementById("text-download");

            iconDefault.classList.add("hidden");
            iconSpin.classList.add("hidden");
            iconDone.classList.add("hidden");

            if (mode === "loading") {
                iconSpin.classList.remove("hidden");
                textDl.textContent = "Proses...";
            } else if (mode === "done") {
                iconDone.classList.remove("hidden");
                btn.classList.remove("bg-sky-600", "hover:bg-sky-700");
                btn.classList.add("bg-emerald-600", "hover:bg-emerald-700");
                textDl.textContent = "Tersimpan";
                setTimeout(() => setStatusTombol("reset"), 2200);
            } else {
                iconDefault.classList.remove("hidden");
                btn.classList.remove("bg-emerald-600", "hover:bg-emerald-700");
                btn.classList.add("bg-sky-600", "hover:bg-sky-700");
                textDl.textContent = "Download";
            }
        }

        function buatKanvasKartu(sumberQr) {
            const canvas = document.createElement("canvas");
            canvas.width = 600;
            canvas.height = 720;
            const ctx = canvas.getContext("2d");

            ctx.fillStyle = "#ffffff";
            ctx.fillRect(0, 0, 600, 720);

            ctx.fillStyle = "#047857";
            ctx.fillRect(0, 0, 600, 95);
            ctx.fillStyle = "#ffffff";
            ctx.font = "bold 24px sans-serif";
            ctx.textAlign = "center";
            ctx.fillText(@json($namaKantor), 300, 56);

            ctx.drawImage(sumberQr, 90, 125, 420, 420);

            ctx.fillStyle = "#0f172a";
            ctx.font = "bold 30px sans-serif";
            ctx.fillText(@json($user->name), 300, 605);

            ctx.fillStyle = "#047857";
            ctx.font = "600 22px sans-serif";
            ctx.fillText(@json($user->jabatan), 300, 645);

            return canvas;
        }

        async function bukaDiBrowserHp(dataUrl, modeCetak = false) {
            const namaFile = @json('QR-' . \Illuminate\Support\Str::slug($user->name) . '.png');
            const res = await fetch("{{ route('admin.pegawai.download-qr', $user->id, false) }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    image_data: dataUrl,
                    filename: namaFile,
                    mode: modeCetak ? "cetak" : "download"
                })
            });

            if (!res.ok) throw new Error("Server menjawab kode " + res.status);
            const {
                url
            } = await res.json();

            if (modeCetak) {
                alert(
                "Kartu QR akan dibuka di browser HP. Tekan ikon titik tiga (⋮) > Bagikan > Cetak untuk mencetak.");
            }

            const bersih = url.replace(/^https?:\/\//, "");
            window.location.href =
                `intent://${bersih}#Intent;scheme=https;action=android.intent.action.VIEW;S.browser_fallback_url=${encodeURIComponent(url)};end`;
        }

        async function aksiDownload(event) {
            buatRipple(event, false);

            const sourceCanvas = qrContainer.querySelector("canvas");
            const sourceImg = qrContainer.querySelector("img");
            const sumberQr = sourceCanvas || (sourceImg && sourceImg.complete ? sourceImg : null);

            if (!sumberQr) {
                alert("QR Code masih dimuat, coba tekan Download sekali lagi.");
                return;
            }

            setStatusTombol("loading");
            const canvas = buatKanvasKartu(sumberQr);
            const namaFile = @json('QR-' . \Illuminate\Support\Str::slug($user->name) . '.png');

            try {
                if (isAplikasiApk()) {
                    await bukaDiBrowserHp(canvas.toDataURL("image/png"), false);
                } else {
                    const link = document.createElement("a");
                    link.href = canvas.toDataURL("image/png");
                    link.download = namaFile;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
                setStatusTombol("done");
            } catch (e) {
                setStatusTombol("reset");
                alert("Gagal mengunduh QR Code: " + e.message);
            }
        }

        async function aksiCetak(event) {
            buatRipple(event, false);

            if (window.AndroidPrint && typeof window.AndroidPrint.printPage === "function") {
                window.AndroidPrint.printPage();
                return;
            }

            if (isAplikasiApk()) {
                const sourceCanvas = qrContainer.querySelector("canvas");
                const sourceImg = qrContainer.querySelector("img");
                const sumberQr = sourceCanvas || (sourceImg && sourceImg.complete ? sourceImg : null);

                if (!sumberQr) {
                    alert("QR Code masih dimuat, coba tekan Cetak sekali lagi.");
                    return;
                }

                try {
                    const canvas = buatKanvasKartu(sumberQr);
                    await bukaDiBrowserHp(canvas.toDataURL("image/png"), true);
                } catch (e) {
                    alert("Gagal menyiapkan halaman cetak: " + e.message);
                }
                return;
            }

            setTimeout(() => {
                window.print();
            }, 180);
        }
    </script>
</body>

</html>
