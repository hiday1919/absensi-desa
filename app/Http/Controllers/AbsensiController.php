<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pengaturan = Pengaturan::first();
        $absenHariIni = Absensi::where('user_id', $user->id)
            ->where('tanggal', now()->toDateString())
            ->first();

        return view('absen.index', compact('user', 'pengaturan', 'absenHariIni'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'qr_token'  => 'required|string',
            'device_id' => 'required|string',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy'  => 'required|numeric',
        ]);

        $user = Auth::user();
        $pengaturan = Pengaturan::first();

        // 1. Validasi Kunci HP (Device Binding)
        if ($user->device_id !== $request->device_id) {
            return response()->json([
                'status'  => false,
                'message' => 'Perangkat tidak cocok! Gunakan HP yang terdaftar pada akun Anda.'
            ], 403);
        }

        // 2. Validasi Kepemilikan QR Pribadi
        if ($user->qr_token !== $request->qr_token) {
            return response()->json([
                'status'  => false,
                'message' => 'QR Code ditolak! Ini bukan kartu QR milik Anda.'
            ], 422);
        }

        // 3. Validasi Akurasi Sinyal GPS (Maksimal toleransi 50m)
        if ($request->accuracy > 50) {
            return response()->json([
                'status'  => false,
                'message' => 'Sinyal GPS kurang akurat (±' . round($request->accuracy) . 'm). Geser ke area yang lebih terbuka.'
            ], 422);
        }

        // 4. Hitung Jarak dari Kantor Desa (Rumus Haversine)
        $jarak = $this->hitungJarakMeter(
            $pengaturan->latitude,
            $pengaturan->longitude,
            $request->latitude,
            $request->longitude
        );

        if ($jarak > $pengaturan->radius_meter) {
            return response()->json([
                'status'  => false,
                'message' => 'Di luar area kantor! Jarak Anda ' . round($jarak) . 'm dari kantor (batas maksimal ' . $pengaturan->radius_meter . 'm).'
            ], 422);
        }

        // 5. Simpan Absen Masuk atau Pulang
        $hariIni = now()->toDateString();
        $absen = Absensi::firstOrNew([
            'user_id' => $user->id,
            'tanggal' => $hariIni,
        ]);

        if (!$absen->exists) {
            $absen->jam_masuk = now()->toTimeString();
            $absen->jarak_masuk = round($jarak);
            $absen->koordinat_masuk = "{$request->latitude},{$request->longitude}";
            $absen->save();

            return response()->json([
                'status'  => true,
                'message' => 'Absen MASUK berhasil dicatat pada ' . $absen->jam_masuk . ' (Jarak: ' . round($jarak) . 'm).'
            ]);
        }

        if (is_null($absen->jam_pulang)) {
            $absen->jam_pulang = now()->toTimeString();
            $absen->jarak_pulang = round($jarak);
            $absen->koordinat_pulang = "{$request->latitude},{$request->longitude}";
            $absen->save();

            return response()->json([
                'status'  => true,
                'message' => 'Absen PULANG berhasil dicatat pada ' . $absen->jam_pulang . ' (Jarak: ' . round($jarak) . 'm).'
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Anda sudah menyelesaikan absen masuk dan pulang hari ini.'
        ], 422);
    }

    private function hitungJarakMeter($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1 - $a)));
    }
}