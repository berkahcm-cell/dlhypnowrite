<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'dlhw:create-admin
        {email : Email administrator}
        {--name=Administrator : Nama administrator}
        {--password= : Kata sandi (minimal 8 karakter); lebih aman diisi lewat prompt}';

    protected $description = 'Membuat atau memperbarui akun administrator teknis';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email tidak valid.');

            return self::FAILURE;
        }

        $password = $this->option('password') ?: $this->secret('Kata sandi admin (minimal 8 karakter)');

        if (! is_string($password) || strlen($password) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => (string) ($this->option('name') ?: 'Administrator'),
                'role' => UserRole::Admin,
                'password' => $password,
                'is_active' => true,
            ],
        );

        $this->info('Akun administrator siap digunakan.');
        $this->line('Email: '.$user->email);
        $this->line('Nama : '.$user->name);

        return self::SUCCESS;
    }
}
