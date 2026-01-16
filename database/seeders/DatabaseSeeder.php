<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Faker\Factory as Faker;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Run User Seeder (Auth)
        $this->call(UserSeeder::class);

        // 2. Create Master Data: Paket
        $pakets = [
            ['nama_paket' => 'Cuci Komplit (Cuci+Setrika)', 'harga_per_kg' => 7000],
            ['nama_paket' => 'Cuci Kering (Dry Clean)', 'harga_per_kg' => 6000],
            ['nama_paket' => 'Setrika Saja', 'harga_per_kg' => 5000],
            ['nama_paket' => 'Cuci Bedcover', 'harga_per_kg' => 20000],
            ['nama_paket' => 'Express 1 Hari', 'harga_per_kg' => 10000],
        ];

        foreach ($pakets as $p) {
            Paket::create($p);
        }

        // 3. Create Master Data: Pelanggan (20 Orang)
        $faker = Faker::create('id_ID');
        $pelangganIds = [];

        for ($i = 0; $i < 20; $i++) {
            $pelanggan = Pelanggan::create([
                'nama' => $faker->name,
                'no_hp' => $faker->phoneNumber,
                'alamat' => $faker->address,
            ]);
            $pelangganIds[] = $pelanggan->id;
        }

        // 4. Create Transactions (75 Data)
        // Retrieve paket IDs for random selection
        $paketIds = Paket::pluck('id')->toArray();

        for ($i = 0; $i < 75; $i++) {
            // Random Paket & Berat
            $paketId = $faker->randomElement($paketIds);
            $paket = Paket::find($paketId);
            $berat = $faker->numberBetween(2, 10);
            $total = $berat * $paket->harga_per_kg;

            // Random Date (Last 30 Days) using Carbon explicitly
            // $faker->dateTimeBetween is okay, but purely using timestamps here for simplicity with Carbon helper
            $date = Carbon::today()->subDays(rand(0, 30));

            // Random Status
            $status = $faker->randomElement(['Proses', 'Selesai', 'Diambil']);

            Transaksi::create([
                'pelanggan_id' => $faker->randomElement($pelangganIds),
                'paket_id' => $paketId,
                'berat_kg' => $berat,
                'total_bayar' => $total,
                'tanggal_masuk' => $date,
                'status' => $status,
                'created_at' => $date, // Sync created_at for Chart logic
                'updated_at' => $date,
            ]);
        }
    }
}
