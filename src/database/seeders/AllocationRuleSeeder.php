<?php

namespace Database\Seeders;

use App\Models\AllocationRule;
use App\Models\AllocationRuleItem;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AllocationRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AllocationRule::create([
            'name' => '給料',
            'category_id' => Category::where('name', '基本給')->firstOrFail(),
            'is_active' => true,
        ]);

        AllocationRule::create([
            'name' => '賞与',
            'category_id' => Category::where('name', '賞与')->firstOrFail(),
            'is_active' => true,
        ]);
    }
}
