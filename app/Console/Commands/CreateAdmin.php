<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:create')]
#[Description('Create an administrator account')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $name = $this->ask('Admin name');
        $email = $this->ask('Admin email');
        $password = $this->secret('Password (minimum 10 characters)');
        $confirmation = $this->secret('Confirm password');

        if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 10 || $password !== $confirmation) {
            $this->error('Provide a name, valid email, and matching password of at least 10 characters.');
            return self::FAILURE;
        }

        if (\App\Models\User::where('email', $email)->exists()) {
            $this->error('An account already uses that email.');
            return self::FAILURE;
        }

        \App\Models\User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'is_admin' => true,
        ]);

        $this->info('Administrator account created.');
        return self::SUCCESS;
    }
}
