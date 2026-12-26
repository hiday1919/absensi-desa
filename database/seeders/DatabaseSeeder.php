<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pengaturan::create([
            'nama_kantor'  => 'Kantor Balai Desa',
            'latitude'     => -6.9712340,
            'longitude'    => 108.9654320,
            'radius_meter' => 50,
        ]);

        User::create([
            'name'     => 'Admin Desa',
            'jabatan'  => 'Operator Desa',
            'email'    => 'admin@desa.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Budi Santoso',
            'jabatan'  => 'Sekretaris Desa',
            'email'    => 'budi@desa.id',
            'password' => Hash::make('password'),
            'role'     => 'pegawai',
            'qr_token' => (string) Str::uuid(),
        ]);
    }
}