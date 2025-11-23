<?php

namespace Database\Seeders;

use App\Models\TestCategory;
use Illuminate\Database\Seeder;

class TestCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_ar' => 'Hematology', 'name_en' => 'Hematology', 'sort_order' => 1],
            ['name_ar' => 'Chemistry', 'name_en' => 'Chemistry', 'sort_order' => 2],
            ['name_ar' => 'Immunology', 'name_en' => 'Immunology', 'sort_order' => 3],
            ['name_ar' => 'Hormones', 'name_en' => 'Hormones', 'sort_order' => 4],
            ['name_ar' => 'Urine / Stool', 'name_en' => 'Urine / Stool', 'sort_order' => 5],
        ];

        foreach ($categories as $category) {
            TestCategory::create($category);
        }
    }
}

