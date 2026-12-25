<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_each_role_opens_its_own_dashboard(): void
    {
        foreach (['admin', 'sender', 'recipient', 'cashier'] as $role) {
            $this->actingAs(User::where('role', $role)->first())->get("/$role")->assertOk();
        }
    }

    public function test_sender_cannot_open_admin(): void
    {
        $this->actingAs(User::where('role', 'sender')->first())->get('/admin')->assertForbidden();
    }
}
