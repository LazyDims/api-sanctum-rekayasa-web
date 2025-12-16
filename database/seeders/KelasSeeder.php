<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $guruIds = DB::table('gurus')->pluck('id')->toArray();

        $kelas = [
            ['nama_kelas' => 'X-A', 'wali_kelas' => $guruIds[0] ?? null, 'created_at' => $now, 'updated_at' => $now],
            ['nama_kelas' => 'X-B', 'wali_kelas' => $guruIds[1] ?? null, 'created_at' => $now, 'updated_at' => $now],
            ['nama_kelas' => 'XI-A', 'wali_kelas' => $guruIds[2] ?? null, 'created_at' => $now, 'updated_at' => $now],
            ['nama_kelas' => 'XI-B', 'wali_kelas' => $guruIds[3] ?? null, 'created_at' => $now, 'updated_at' => $now],
            ['nama_kelas' => 'XII-A', 'wali_kelas' => $guruIds[4] ?? null, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('kelas')->insert($kelas);
    }
}
