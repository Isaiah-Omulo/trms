<?php

namespace Database\Seeders;

use App\Models\RequestItem;
use Illuminate\Database\Seeder;

class RequestItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RequestItem::factory()
            ->count(5)
            ->create();
    }
}
