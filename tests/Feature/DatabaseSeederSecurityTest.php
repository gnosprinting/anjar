<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_does_not_create_an_admin_account_with_known_credentials(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 0);
    }
}
