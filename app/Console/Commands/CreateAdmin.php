<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

#[Signature('app:create-admin')]
#[Description('Buat akun administrator untuk mengelola portofolio')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        if (User::query()->exists()) {
            $this->components->error('Akun admin sudah ada. Pembuatan admin tambahan dinonaktifkan.');

            return self::FAILURE;
        }

        $name = $this->components->ask('Nama admin');
        $email = $this->components->ask('Email admin');

        if (! is_string($name) || trim($name) === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Nama dan format email harus valid.');

            return self::INVALID;
        }

        $password = $this->secret('Kata sandi admin (minimal 12 karakter)');
        $confirmed = $this->secret('Ulangi kata sandi');

        if (! is_string($password) || strlen($password) < 12 || $password !== $confirmed) {
            $this->components->error('Kata sandi harus minimal 12 karakter dan kedua isian harus sama.');

            return self::INVALID;
        }

        User::create([
            'name' => trim($name),
            'email' => strtolower(trim($email)),
            'password' => Hash::make($password),
        ]);

        $this->components->info('Akun admin dibuat. Silakan masuk melalui /login.');

        return self::SUCCESS;
    }
}
