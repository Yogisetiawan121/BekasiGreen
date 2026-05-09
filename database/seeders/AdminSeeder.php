<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Create the default admin account.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bekasigreen.co.id'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        $this->command->info('✅ Admin account created:');
        $this->command->info('   Email:    admin@bekasigreen.co.id');
        $this->command->info('   Password: admin123');
    }
}
