<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'store_name'       => 'Meubel Hidayah',
            'whatsapp'         => '6287855160288',
            'address'          => 'Jl. Kalianak Timur Gang Lebar No. 182 RT.9/RW.7 , Krembangan , Surabaya 60178',
            'email'            => 'info@meubelhidayah.com',
            'free_shipping_min' => '1000000',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
