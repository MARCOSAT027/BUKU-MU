<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_seeded_account_is_verified(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'adminmu@admin.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertNotNull($admin->email_verified_at);
    }
}
