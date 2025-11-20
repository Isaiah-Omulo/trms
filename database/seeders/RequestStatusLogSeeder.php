<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RequestStatusLog;

class RequestStatusLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RequestStatusLog::factory()
            ->count(5)
            ->create();
    }
}
