<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kontak;

class KontakSeeder extends Seeder
{
    public function run(): void
    {
        Kontak::create([
            'nama'    => 'Budi Santoso',
            'email'   => 'budi@example.com',
            'telepon' => '081234567890',
            'pesan'   => 'Halo, ini pesan dari Budi.',
        ]);

        Kontak::create([
            'nama'    => 'Siti Aminah',
            'email'   => 'siti@example.com',
            'telepon' => '089876543210',
            'pesan'   => 'Ini pesan dari Siti.',
        ]);
    }
}
