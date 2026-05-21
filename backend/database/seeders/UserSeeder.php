<?php

// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin user already exists
        $adminExists = User::where('email', 'admin@bakery.com')->exists();

        if (!$adminExists) {
            // Create Admin User
            User::create([
                'name' => 'Admin',
                'email' => 'admin@bakery.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);

            $this->command->info('✅ Admin user created successfully!');
            $this->command->info('📧 Email: admin@bakery.com');
            $this->command->info('🔐 Password: password');
        } else {
            $this->command->warn('⚠️  Admin user already exists!');
        }

        // Optional: Create additional test users
        $this->createTestUsers();
    }

    /**
     * Create additional test users (optional)
     */
    private function createTestUsers(): void
    {
        // Check if salesperson user exists
        $salespersonExists = User::where('email', 'salesperson@bakery.com')->exists();

        if (!$salespersonExists) {
            User::create([
                'name' => 'Test Salesperson',
                'email' => 'salesperson@bakery.com',
                'password' => Hash::make('password'),
                'role' => 'salesperson',
                'email_verified_at' => now(),
            ]);

            $this->command->info('✅ Salesperson user created successfully!');
            $this->command->info('📧 Email: salesperson@bakery.com');
            $this->command->info('🔐 Password: password');
        }
    }
}