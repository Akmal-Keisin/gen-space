<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $data = [
            ['id' => 11, 'province' => 'Aceh (NAD)', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'province' => 'Sumatera Utara', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'province' => 'Sumatera Barat', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 14, 'province' => 'Riau', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'province' => 'Jambi', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 16, 'province' => 'Sumatera Selatan', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 17, 'province' => 'Bengkulu', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 18, 'province' => 'Lampung', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 19, 'province' => 'Kepulauan Bangka Belitung', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 21, 'province' => 'Kepulauan Riau', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 31, 'province' => 'Dki Jakarta', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 32, 'province' => 'Jawa Barat', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 33, 'province' => 'Jawa Tengah', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 34, 'province' => 'Daerah Istimewa Yogyakarta', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 35, 'province' => 'Jawa Timur', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 36, 'province' => 'Banten', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 51, 'province' => 'Bali', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 52, 'province' => 'Nusa Tenggara Barat', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 53, 'province' => 'Nusa Tenggara Timur', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 61, 'province' => 'Kalimantan Barat', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 62, 'province' => 'Kalimantan Tengah', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 63, 'province' => 'Kalimantan Selatan', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 64, 'province' => 'Kalimantan Timur', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 65, 'province' => 'Kalimantan Utara', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 71, 'province' => 'Sulawesi Utara', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 72, 'province' => 'Sulawesi Tengah', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 73, 'province' => 'Sulawesi Selatan', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 74, 'province' => 'Sulawesi Tenggara', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 75, 'province' => 'Gorontalo', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 76, 'province' => 'Sulawesi Barat', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 81, 'province' => 'Maluku', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 82, 'province' => 'Maluku Utara', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 91, 'province' => 'Papua', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 92, 'province' => 'Papua Barat', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 93, 'province' => 'Papua Selatan', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 94, 'province' => 'Papua Tengah', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 95, 'province' => 'Papua Pegunungan', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 96, 'province' => 'Papua Barat Daya', 'created_at' => $now, 'updated_at' => $now],
        ];

        // Upsert to make this seeder idempotent (safe to run multiple times)
        DB::table('provinces')->upsert(
            $data,
            ['id'],                    // unique by id
            ['province', 'updated_at'] // update name and timestamp on conflict
        );
    }
}
