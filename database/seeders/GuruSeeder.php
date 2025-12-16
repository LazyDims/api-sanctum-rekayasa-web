<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $gurus = [
            ['nama' => 'Ahmad Fauzi', 'nip' => 'GURU001', 'mata_pelajaran' => 'Matematika', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Siti Nurhayati', 'nip' => 'GURU002', 'mata_pelajaran' => 'Bahasa Indonesia', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Budi Santoso', 'nip' => 'GURU003', 'mata_pelajaran' => 'IPA', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Rina Maulida', 'nip' => 'GURU004', 'mata_pelajaran' => 'Sejarah', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Dedi Kurniawan', 'nip' => 'GURU005', 'mata_pelajaran' => 'Pendidikan Jasmani', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('gurus')->insert($gurus);
    }
}
