<?php

namespace Database\Seeders;

use App\Models\Career;
use App\Models\Category;
use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([CareerSeekerSeeder::class]);
        $this->call([CompanySeeder::class]);
        $this->call([CategorySeeder::class]);
        $companies = Company::all();
        $categories = Category::all();
        $companies->each(function ($company) use ($categories) {
            $careers = Career::factory(3)->create(['company_id' => $company->company_id, 'category_id' => $categories->random()->category_id]);
        });
        $this->call([ApplicationSeeder::class]);
    }
}
