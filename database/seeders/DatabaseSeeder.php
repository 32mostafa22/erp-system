<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TestCategorySeeder::class,
            TestSeeder::class,
            UserSeeder::class,
        ]);
    }
}
