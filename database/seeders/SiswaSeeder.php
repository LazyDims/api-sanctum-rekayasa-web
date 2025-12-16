<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $kelasIds = DB::table('kelas')->pluck('id')->toArray();

        $siswas = [
            ['nama' => 'Fajar Pratama', 'nis' => 'SIS001', 'kelas_id' => $kelasIds[0] ?? null, 'alamat' => 'Jl. Merdeka 1', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Intan Permata', 'nis' => 'SIS002', 'kelas_id' => $kelasIds[1] ?? null, 'alamat' => 'Jl. Merdeka 2', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Rafi Putra', 'nis' => 'SIS003', 'kelas_id' => $kelasIds[2] ?? null, 'alamat' => 'Jl. Melati 3', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Nina Lestari', 'nis' => 'SIS004', 'kelas_id' => $kelasIds[3] ?? null, 'alamat' => 'Jl. Kenanga 4', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Bayu Wiranto', 'nis' => 'SIS005', 'kelas_id' => $kelasIds[4] ?? null, 'alamat' => 'Jl. Anggrek 5', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('siswas')->insert($siswas);
    }
}
