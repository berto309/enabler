<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        if (app()->environment('production')) {

            $this->call(ProductionEnvironmentSeeder::class);

        }else {
            $this->call([
                BannedSubdomainSeeder::class,
                PersonalWorkspaceSeeder::class,
                ExtraWorkspaceSeeder::class
            ]);
        }
    }
}
