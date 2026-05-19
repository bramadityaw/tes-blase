<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeders to run. Order dependent.
     */
    protected $seeders = [
        UserSeeder::class,
        AssignSupers::class,
        DepsSeeder::class,
        SuperHeadSeeder::class,
        AssetSeeder::class,
        MiscSeeder::class,
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ($this->seeders as $seeder) {
            $seeder = new $seeder();
            $seeder->run();
        }
    }
}
