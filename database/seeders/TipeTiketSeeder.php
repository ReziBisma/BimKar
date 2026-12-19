<?php

namespace Database\Seeders;

use App\Models\TipeTiket;
use Illuminate\Database\Seeder;

class TipeTiketSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Reguler', 'Premium', 'VIP', 'Early Bird'] as $nama) {
            TipeTiket::firstOrCreate(['nama' => $nama]);
        }
    }
}