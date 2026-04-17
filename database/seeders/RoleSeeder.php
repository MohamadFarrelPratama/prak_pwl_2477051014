<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Role; // 🔥 WAJIB INI

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $dosenRole = new Role();
        $dosenRole->name = 'dosen';
        $dosenRole->guard_name = 'web';
        $dosenRole->save();

        $mahasiswaRole = new Role();
        $mahasiswaRole->name = 'mahasiswa';
        $mahasiswaRole->guard_name = 'web';
        $mahasiswaRole->save();
    }
}