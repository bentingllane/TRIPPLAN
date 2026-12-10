<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:promote-user-to-admin {email : Email address of the account to promote}')]
#[Description('Promote an existing TripPlan account to administrator')]
class PromoteUserToAdmin extends Command
{
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No TripPlan account was found for that email address.');

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->info('This account is already an administrator.');

            return self::SUCCESS;
        }

        $user->forceFill(['role' => 'admin'])->save();

        $this->info("{$user->email} is now an administrator.");

        return self::SUCCESS;
    }
}
