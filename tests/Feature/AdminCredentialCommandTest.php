<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCredentialCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creation_requires_matching_long_passwords_and_creates_a_hashed_password(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Nama admin', 'Portfolio Owner')
            ->expectsQuestion('Email admin', 'owner@example.com')
            ->expectsQuestion('Kata sandi admin (minimal 12 karakter)', 'a-long-unique-password')
            ->expectsQuestion('Ulangi kata sandi', 'a-long-unique-password')
            ->assertSuccessful();

        $admin = User::query()->sole();
        $this->assertSame('owner@example.com', $admin->email);
        $this->assertNotSame('a-long-unique-password', $admin->password);
    }

    public function test_admin_creation_refuses_to_add_a_second_user(): void
    {
        User::factory()->create();

        $this->artisan('app:create-admin')->assertFailed();
        $this->assertDatabaseCount('users', 1);
    }
}
