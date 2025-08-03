<?php

namespace Database\Seeders;

use App\Models\Replay;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReplaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          Replay::factory()->count(30)->create();
    }
}
