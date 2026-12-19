<?php

namespace Database\Seeders;

use App\Models\Tiket;
use App\Models\TipeTiket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $reguler = TipeTiket::firstOrCreate(['nama' => 'Reguler'])->id;
        $premium = TipeTiket::firstOrCreate(['nama' => 'Premium'])->id;

        $tickets = [
            [
                'event_id' => 1,
                'tipe_tiket_id' => $premium,
                'harga' => 1500000,
                'stok' => 100,
            ],
            [
                'event_id' => 1,
                'tipe_tiket_id' => $reguler,
                'harga' => 500000,
                'stok' => 500,
            ],
            [
                'event_id' => 2,
                'tipe_tiket_id' => $premium,
                'harga' => 200000,
                'stok' => 300,
            ],
            [
                'event_id' => 3,
                'tipe_tiket_id' => $premium,
                'harga' => 300000,
                'stok' => 200,
            ],
        ];

        foreach ($tickets as $ticket) {
            Tiket::create($ticket);
        }
    }
}