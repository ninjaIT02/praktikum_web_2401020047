<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->create([
            'name' => 'admin',
            'email' => 'admin@lab.test',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $pemohon1 = User::query()->create([
            'name' => 'pemohon_1',
            'email' => 'pemohon_1@lab.test',
            'role' => 'pemohon',
            'password' => Hash::make('password'),
        ]);

        $pemohon2 = User::query()->create([
            'name' => 'pemohon_2',
            'email' => 'pemohon_2@lab.test',
            'role' => 'pemohon',
            'password' => Hash::make('password'),
        ]);

        $jl01 = Jadwal::query()->create([
            'kode' => 'JL01',
            'nama' => 'Senin 09.00',
        ]);

        $jl02 = Jadwal::query()->create([
            'kode' => 'JL02',
            'nama' => 'Rabu 13.00',
        ]);

        Permintaan::query()->create([
            'kode' => 'KS01',
            'user_id' => $pemohon1->id,
            'jadwal_id' => $jl01->id,
            'catatan' => 'Konsultasi persiapan modul praktikum',
            'status' => Permintaan::STATUS_MENUNGGU,
            'catatan_admin' => null,
        ]);

        Permintaan::query()->create([
            'kode' => 'KS02',
            'user_id' => $pemohon2->id,
            'jadwal_id' => $jl02->id,
            'catatan' => 'Konsultasi penggunaan alat laboratorium',
            'status' => Permintaan::STATUS_MENUNGGU,
            'catatan_admin' => null,
        ]);
    }
}
