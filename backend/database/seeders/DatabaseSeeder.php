<?php

// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');
        $this->command->newLine();

        // Call UserSeeder
        $this->call([
            UserSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('✅ Database seeding completed!');
    }
}