<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $pengaturan = Pengaturan::first();
        $pegawais = User::where('role', 'pegawai')->latest()->get();
        $tanggal = $request->input('tanggal', now()->toDateString());
        $absensis = Absensi::with('user')
            ->where('tanggal', $tanggal)
            ->latest()
            ->get();

        return view('admin.dashboard', compact('pengaturan', 'pegawais', 'absensis', 'tanggal'));
    }

    public function updatePengaturan(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $data = $request->validate([
            'nama_kantor'  => 'required|string|max:255',
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
            'radius_meter' => 'required|integer|min:10|max:500',
        ]);

        Pengaturan::first()->update($data);

        return back()->with('success', 'Titik koordinat & radius kantor berhasil disimpan.');
    }

    public function storePegawai(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $request->validate([
            'name'     => 'required|string|max:255',
            'jabatan'  => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'jabatan'  => $request->jabatan,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pegawai',
            'qr_token' => (string) Str::uuid(),
        ]);

        return back()->with('success', 'Pegawai baru dan QR pribadi berhasil dibuat.');
    }

    public function updatePegawai(Request $request, User $user)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        if ($user->role !== 'pegawai') {
            return back()->with('error', 'Data yang dipilih bukan akun perangkat desa.');
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'jabatan'  => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        $dataUpdate = [
            'name'    => $validated['name'],
            'jabatan' => $validated['jabatan'],
            'email'   => $validated['email'],
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($validated['password']);
        }

        if ($request->boolean('reset_device')) {
            $dataUpdate['device_id'] = null;
        }

        $user->update($dataUpdate);

        return back()->with('success', "Data perangkat desa {$user->name} berhasil diperbarui.");
    }

    public function resetHp(User $user)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $user->update(['device_id' => null]);

        return back()->with('success', "Kunci HP milik {$user->name} berhasil direset.");
    }

    public function cetakQr(User $user)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        return view('admin.cetak-qr', compact('user'));
    }
 public function downloadQr(Request $request, User $user)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $request->validate([
            'image_data' => 'required|string',
        ]);

        $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $request->image_data);
        $binary = base64_decode($base64, true);

        abort_if($binary === false, 422, 'Format gambar QR tidak valid.');

        $token = Str::random(40);
        Cache::put('qr_dl_' . $token, [
            'binary'   => $binary,
            'filename' => 'QR-' . Str::slug($user->name) . '.png',
        ], now()->addMinutes(5));

        return response()->json([
            'url' => route('qr.ambil', $token),
        ]);
    }

    public function ambilFileQr(string $token)
    {
        $data = Cache::get('qr_dl_' . $token);
        abort_if(!$data, 404, 'Link unduhan sudah kedaluwarsa.');

        return response($data['binary'])
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $data['filename'] . '"')
            ->header('Content-Length', strlen($data['binary']));
    }

    public function destroyPegawai(User $user)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $user->delete();

        return back()->with('success', 'Data pegawai berhasil dihapus.');
    }

    public function exportRekap(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $mode = $request->query('mode', 'harian');
        $tanggal = $request->query('tanggal', date('Y-m-d'));
        $pengaturan = Pengaturan::first();
        $namaKantor = $pengaturan ? $pengaturan->nama_kantor : 'Kantor Desa';

        $query = Absensi::with('user')
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_masuk', 'asc');

        if ($mode === 'bulanan') {
            $bulan = date('Y-m', strtotime($tanggal));
            $query->where('tanggal', 'like', $bulan . '%');
            $judulPeriode = 'Periode Bulan: ' . date('m-Y', strtotime($tanggal));
            $namaFile = 'Rekap-Absensi-Bulanan-' . $bulan . '.xls';
        } else {
            $query->whereDate('tanggal', $tanggal);
            $judulPeriode = 'Tanggal: ' . date('d-m-Y', strtotime($tanggal));
            $namaFile = 'Rekap-Absensi-Harian-' . $tanggal . '.xls';
        }

        $absensis = $query->get();

        $html = view('admin.export_rekap', compact('absensis', 'namaKantor', 'judulPeriode'))->render();

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $namaFile . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}