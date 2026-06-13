<?php

namespace Database\Seeders;

use App\Models\Season;
use Illuminate\Database\Seeder;

class SeasonSeeder extends Seeder
{
    public function run(): void
    {
        Season::factory()->create([
            'name' => '春',
        ]);

        Season::factory()->create([
            'name' => '夏',
        ]);

        Season::factory()->create([
            'name' => '秋',
        ]);

        Season::factory()->create([
            'name' => '冬',
        ]);
    }
}
