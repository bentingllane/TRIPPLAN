<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();

        $this->call(TouristDestinationSeeder::class);

        $this->seedTestAccount('TripPlan Admin', 'admin@tripplan.test', 'TripPlanAdmin!2026', 'admin');
        $this->seedTestAccount('TripPlan Staff', 'staff@tripplan.test', 'TripPlanStaff!2026', 'staff');
    }

    private function seedTestAccount(string $name, string $email, string $password, string $role): void
    {
        $user = User::withTrashed()->firstOrNew(['email' => $email]);

        if ($user->trashed()) {
            $user->restore();
        }

        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_fingerprint' => User::passwordFingerprint($password),
            'role' => $role,
            'account_status' => 'approved',
            'email_verified_at' => now(),
        ])->save();
    }
}
