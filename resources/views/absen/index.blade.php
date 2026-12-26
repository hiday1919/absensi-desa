<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Absensi - {{ $pengaturan->nama_kantor }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
</head>

<body class="bg-slate-100 min-h-screen text-slate-800 pb-10">
    <nav class="bg-emerald-700 text-white px-4 py-3.5 flex justify-between items-center shadow">
        <div>
            <h1 class="font-bold text-sm">{{ $pengaturan->nama_kantor }}</h1>
            <p class="text-[11px] text-emerald-100">{{ $user->name }} ({{ $user->jabatan }})</p>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-emerald-800 hover:bg-emerald-900 px-3 py-1.5 rounded text-xs font-medium">Keluar</button>
        </form>
    </nav>

    <div class="max-w-md mx-auto p-4 space-y-4">
        <div class="bg-white rounded-xl shadow-sm border p-4">
            <div class="flex justify-between items-center mb-3">
                <span class="text-xs font-semibold text-slate-500">Status Hari Ini</span>
                <span class="text-xs font-bold text-emerald-700">{{ now()->translatedFormat('d M Y') }}</span>
            </div>
            <div class="grid grid-cols-2 gap-3 text-center">
                <div class="bg-slate-50 p-3 rounded-lg border">
                    <p class="text-[11px] text-slate-500">Jam Masuk</p>
                    <p class="text-lg font-bold text-slate-800 mt-0.5">{{ $absenHariIni->jam_masuk ?? '--:--' }}</p>
                </div>
                <div class="bg-slate-50 p-3 rounded-lg border">
                    <p class="text-[11px] text-slate-500">Jam Pulang</p>
                    <p class="text-lg font-bold text-slate-800 mt-0.5">{{ $absenHariIni->jam_pulang ?? '--:--' }}</p>
                </div>
            </div>
        </div>

        <div id="gps-box"
            class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-xs font-medium flex items-center justify-between gap-2">
            <span id="gps-text">Mencari titik koordinat GPS Anda...</span>
            <button type="button" onclick="mulaiGps()"
                class="shrink-0 bg-white border border-amber-300 text-amber-900 px-2.5 py-1 rounded-lg text-[11px] font-semibold">
                Refresh GPS
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-4 space-y-3">
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-sm">Arahkan Kamera ke Kartu QR</h2>
                <span class="text-[11px] bg-slate-100 px-2 py-0.5 rounded text-slate-600">Radius Maks:
                    {{ $pengaturan->radius_meter }}m</span>
            </div>
            <div id="reader" class="rounded-lg overflow-hidden border min-h-[220px]"></div>
        </div>
    </div>

    <script>
        let deviceId = localStorage.getItem('desa_device_id');
        if (!deviceId) {
            deviceId = crypto.randomUUID();
            localStorage.setItem('desa_device_id', deviceId);
        }

        let currentCoords = null;
        let watchId = null;
        const gpsBox = document.getElementById('gps-box');
        const gpsText = document.getElementById('gps-text');

        function tampilkanSuksesGps(pos) {
            currentCoords = pos.coords;
            const akurasi = Math.round(pos.coords.accuracy);
            gpsBox.className =
                'bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-medium flex items-center justify-between gap-2';
            gpsText.textContent = `GPS Terkunci (Akurasi: ±${akurasi}m) — Siap scan QR.`;
        }

        function tampilkanErrorGps(err) {
            gpsBox.className =
                'bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-medium flex items-center justify-between gap-2';
            if (err.code === 1) {
                gpsText.textContent = 'Izin lokasi ditolak! Aktifkan izin Lokasi untuk browser ini.';
            } else if (err.code === 3) {
                gpsText.textContent = 'Sinyal GPS lambat. Geser dekat jendela/luar ruangan lalu ketuk Refresh GPS.';
            } else {
                gpsText.textContent = 'GPS tidak tersedia. Pastikan fitur Lokasi HP menyala.';
            }
        }

        function mulaiGps() {
            if (!navigator.geolocation) {
                gpsText.textContent = 'Browser tidak mendukung GPS.';
                return;
            }

            gpsBox.className =
                'bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-xs font-medium flex items-center justify-between gap-2';
            gpsText.textContent = 'Mencari titik koordinat GPS Anda...';

            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
            }

            navigator.geolocation.getCurrentPosition(
                tampilkanSuksesGps,
                () => {}, {
                    enableHighAccuracy: false,
                    maximumAge: 5000,
                    timeout: 5000
                }
            );

            watchId = navigator.geolocation.watchPosition(
                tampilkanSuksesGps,
                tampilkanErrorGps, {
                    enableHighAccuracy: true,
                    maximumAge: 3000,
                    timeout: 15000
                }
            );
        }

        mulaiGps();

        const configScanner = {
            fps: 10,
            qrbox: {
                width: 220,
                height: 220
            }
        };

        if (typeof Html5QrcodeScanType !== 'undefined') {
            configScanner.supportedScanTypes = [Html5QrcodeScanType.SCAN_TYPE_CAMERA];
        }

        const scanner = new Html5QrcodeScanner("reader", configScanner, false);

        scanner.render((decodedText) => {
            if (!currentCoords) {
                alert('Tunggu hingga kotak status GPS berwarna hijau sebelum scan QR.');
                return;
            }

            scanner.pause();

            fetch("/absen/scan", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        qr_token: decodedText,
                        device_id: deviceId,
                        latitude: currentCoords.latitude,
                        longitude: currentCoords.longitude,
                        accuracy: currentCoords.accuracy
                    })
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.status) {
                        window.location.reload();
                    } else {
                        scanner.resume();
                    }
                })
                .catch(() => {
                    alert('Terjadi kesalahan koneksi ke server.');
                    scanner.resume();
                });
        });
    </script>
</body>

</html>
