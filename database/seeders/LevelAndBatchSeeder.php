<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelAndBatchSeeder extends Seeder
{
    public function run(): void
    {
        Level::firstOrCreate(
            ['code' => 'LVL-1'],
            ['name' => 'Level 1 - Foundation', 'sort_order' => 1, 'is_active' => true]
        );

        Level::firstOrCreate(
            ['code' => 'LVL-2'],
            ['name' => 'Level 2 - Intermediate', 'sort_order' => 2, 'is_active' => true]
        );

        Batch::firstOrCreate(
            ['code' => 'B2027'],
            [
                'name' => 'Batch 2027',
                'start_date' => '2027-01-01',
                'end_date' => '2027-06-30',
                'is_active' => true,
            ]
        );
    }
}
