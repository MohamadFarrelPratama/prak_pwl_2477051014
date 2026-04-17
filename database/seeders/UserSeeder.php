<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 🔥 pastikan role ada
        Role::firstOrCreate(['name' => 'dosen', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);

        // 🔥 user Farrel
        UserModel::firstOrCreate([
            'email' => 'farrel@test.com',
        ], [
            'name' => 'Mohamad Farrel Pratama',
            'npm' => '2477051014',
            'kelas_id' => Kelas::where('nama_kelas', 'A')->value('id'),
            'password' => Hash::make('password'),
        ])->assignRole('mahasiswa');

        // 🔥 dosen
        $dosen = UserModel::firstOrCreate([
            'email' => 'dosen@test.com',
        ], [
            'name' => 'DosenIlkomp',
            'npm' => '1234567890',
            'kelas_id' => Kelas::where('nama_kelas', 'B')->value('id'),
            'password' => Hash::make('205167890'),
        ]);

        $dosen->assignRole('dosen');

        // 🔥 mahasiswa
        $mahasiswa = UserModel::firstOrCreate([
            'email' => 'mahasiswa@test.com',
        ], [
            'name' => 'MahasiswaIlkomp',
            'npm' => '1234567891',
            'kelas_id' => Kelas::where('nama_kelas', 'A')->value('id'),
            'password' => Hash::make('778899'),
        ]);

        $mahasiswa->assignRole('mahasiswa');
    }
}