<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'tax_enabled' => '1',
            'tax_rate_percent' => '10',
            'points_enabled' => '1',
            'points_per_rp' => '10000',
            'store_name' => 'Smart RestoPOS',
            'store_address' => 'Jl. Contoh No. 123, Jakarta',
            'store_phone' => '021-000000',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
