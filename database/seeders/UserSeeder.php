<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('ADMIN_USERNAME', 'admin');
        $password = env('ADMIN_PASSWORD');
        $generatedPassword = null;

        $user = User::firstOrNew(['username' => $username]);
        $user->name = env('ADMIN_NAME', 'Wathba Admin');
        $user->email = env('ADMIN_EMAIL', 'admin@wathba.org');
        $user->role = 'admin';

        if (! $user->exists || ! $user->password) {
            $generatedPassword = $password ?: Str::password(32);
            $user->password = Hash::make($generatedPassword);
        }

        $user->save();

        if ($generatedPassword && ! $password) {
            $this->command?->warn('Generated a random admin password. Set ADMIN_PASSWORD in production and change it from the admin settings page.');
        }
    }
}
