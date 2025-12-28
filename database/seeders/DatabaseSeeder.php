<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminUserSeeder::class,
            RequestCategorySeeder::class,
            RequestStatusTypeSeeder::class,
            RequestTypeSeeder::class,
            ProjectCategorySeeder::class,
            ProjectStatusSeeder::class,
            GovernorateSeeder::class,
            ProjectSeeder::class,
            NewsCategorySeeder::class,
            ServiceCategorySeeder::class,
            // Content Management Seeders
            PageSeeder::class,
            ContentTypeSeeder::class,
            ContentSeeder::class,
            ContentInfoSeeder::class,
        ]);
    }
}
