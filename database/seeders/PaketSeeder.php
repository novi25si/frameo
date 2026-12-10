<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paket;

class PaketSeeder extends Seeder
{
    public function run(): void
    {
        Paket::updateOrCreate(
            ['nama' => 'Basic'],
            [
                'harga' => 75000,
                'jumlah_orang' => '1-2 Orang',
                'durasi' => '15 Menit',
                'softcopy' => '10 Softcopy',
                'cetak' => '1 Cetak 4R',
                'unggulan' => false,
            ]
        );

        Paket::updateOrCreate(
            ['nama' => 'Couple'],
            [
                'harga' => 120000,
                'jumlah_orang' => '2 Orang',
                'durasi' => '25 Menit',
                'softcopy' => 'Semua Softcopy',
                'cetak' => '2 Cetak 4R',
                'unggulan' => true,
            ]
        );

        Paket::updateOrCreate(
            ['nama' => 'Group'],
            [
                'harga' => 180000,
                'jumlah_orang' => '3-6 Orang',
                'durasi' => '30 Menit',
                'softcopy' => 'Semua Softcopy',
                'cetak' => '4 Cetak 4R',
                'unggulan' => false,
            ]
        );
    }
}
