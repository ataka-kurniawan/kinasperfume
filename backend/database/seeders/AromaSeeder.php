<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Aroma;

class AromaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aromas = [
            ['name' => 'Vanilla', 'description' => 'Manis dan lembut'],
            ['name' => 'Floral', 'description' => 'Bunga-bungaan segar'],
            ['name' => 'Musk', 'description' => 'Hangat dan sensual'],
            ['name' => 'Oud', 'description' => 'Kayu eksotis dan mewah'],
            ['name' => 'Citrus', 'description' => 'Segar dan cerah'],
            ['name' => 'Woody', 'description' => 'Aroma kayu alami'],
        ];

        foreach ($aromas as $aroma) {
            Aroma::create($aroma);
        }
    }
}
