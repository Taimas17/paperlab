<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminTableSeeder extends Seeder
{
    /**
     * Compte de démonstration, au mot de passe public : jamais en production.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('Compte administrateur de démonstration non créé en production.');

            return;
        }

        (new User)->forceFill([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'paperlab',
            'is_admin' => true,
        ])->save();
    }
}
