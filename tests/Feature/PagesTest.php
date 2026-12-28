<?php

namespace Tests\Feature;

use App\Models\Recipient;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Opens every page, so a broken template shows up as a failed test. */
class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function user(string $role): User
    {
        return User::where('role', $role)->orderBy('id')->first();
    }

    public function test_public_pages(): void
    {
        foreach (['/', '/how-it-works', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_every_role_page_and_the_whole_journey(): void
    {
        $this->actingAs($this->user('sender'))->post('/sender/transfers', [
            'recipient_id' => Recipient::first()->id,
            'usd_amount' => 200,
        ]);
        $transfer = Transfer::firstOrFail();
        $show = "/transfers/{$transfer->id}";

        $this->actingAs($this->user('sender'))->post("/sender/transfers/{$transfer->id}/pay");

        foreach (['/sender', '/sender/transfers', '/sender/transfers/create', '/sender/recipients',
            '/sender/recipients/create', '/sender/recipients/1/edit', '/profile', $show] as $url) {
            $this->actingAs($this->user('sender'))->get($url)->assertOk();
        }

        $this->actingAs($this->user('cashier'))->get('/cashier/requests')->assertOk()->assertSee('Demo Son');
        $this->actingAs($this->user('cashier'))->post("/cashier/requests/{$transfer->id}/accept");

        foreach (['/cashier', '/cashier/history', $show] as $url) {
            $this->actingAs($this->user('cashier'))->get($url)->assertOk();
        }

        $this->actingAs($this->user('cashier'))->post("/cashier/transfers/{$transfer->id}/send", ['payout_reference' => 'SIM-1']);

        foreach (['/recipient', $show, "$show/receipt"] as $url) {
            $this->actingAs($this->user('recipient'))->get($url)->assertOk();
        }

        foreach (['/admin', '/admin/transfers', '/admin/transfers?search=Demo', '/admin/transfers/export',
            '/admin/users', '/admin/cashiers', '/admin/settings', $show] as $url) {
            $this->actingAs($this->user('admin'))->get($url)->assertOk();
        }
    }

    public function test_login_needs_the_matching_role(): void
    {
        $login = ['email' => 'sender@demo.test', 'password' => 'password'];

        $this->post('/login', $login + ['role' => 'cashier'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', $login + ['role' => 'sender'])->assertRedirect('/sender');
    }
}
