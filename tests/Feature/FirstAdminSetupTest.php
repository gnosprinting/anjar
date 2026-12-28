<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FirstAdminSetupTest extends TestCase
{
    use RefreshDatabase;

    private const LAPTOP_IP = '100.126.143.9';

    public function test_allowed_tailnet_laptop_can_open_one_time_admin_setup(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => self::LAPTOP_IP])
            ->get('/setup-admin')
            ->assertOk()
            ->assertSee('Buat akun administrator');
    }

    public function test_first_admin_setup_creates_account_and_locks_itself(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => self::LAPTOP_IP])
            ->post('/setup-admin', [
                'name' => 'Anjar',
                'email' => 'anjar.hexacore@gmail.com',
                'password' => 'fresh-password-2026',
                'password_confirmation' => 'fresh-password-2026',
            ])
            ->assertRedirect('/admin');

        $admin = User::query()->where('email', 'anjar.hexacore@gmail.com')->firstOrFail();
        $this->assertSame('Anjar', $admin->name);
        $this->assertTrue(Hash::check('fresh-password-2026', $admin->password));
        $this->assertAuthenticatedAs($admin);

        $this->withServerVariables(['REMOTE_ADDR' => self::LAPTOP_IP])
            ->get('/setup-admin')
            ->assertNotFound();
    }

    public function test_admin_setup_rejects_other_ips_even_with_a_spoofed_forwarded_ip(): void
    {
        $this->withServerVariables([
            'REMOTE_ADDR' => '100.126.143.55',
            'HTTP_X_FORWARDED_FOR' => self::LAPTOP_IP,
        ])->get('/setup-admin')->assertNotFound();
    }

    public function test_admin_setup_validates_password_confirmation_and_minimum_length(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => self::LAPTOP_IP])
            ->from('/setup-admin')
            ->post('/setup-admin', [
                'name' => 'Anjar',
                'email' => 'anjar.hexacore@gmail.com',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertSessionHasErrors(['password']);

        $this->assertDatabaseCount('users', 0);
    }
}
