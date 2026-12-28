<?php

namespace Tests\Feature;

use App\Models\Cashier;
use App\Models\Recipient;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransferFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function createAndPay(): Transfer
    {
        $sender = User::where('role', 'sender')->first();

        $this->actingAs($sender)->post('/sender/transfers', [
            'recipient_id' => Recipient::first()->id,
            'usd_amount' => 200,
        ]);
        $transfer = Transfer::firstOrFail();
        $this->actingAs($sender)->post("/sender/transfers/{$transfer->id}/pay");

        // the first cashier accepts the request
        $cashier = Cashier::orderBy('id')->first();
        $this->actingAs($cashier->user)->post("/cashier/requests/{$transfer->id}/accept");

        return $transfer->fresh();
    }

    public function test_full_flow_and_amounts(): void
    {
        $transfer = $this->createAndPay();

        $this->assertSame('assigned', $transfer->status);
        $this->assertEquals(980000, $transfer->egp_net);
        $this->assertEquals(4020000, $transfer->cashier->balance);

        $this->actingAs($transfer->cashier->user)
            ->post("/cashier/transfers/{$transfer->id}/send", ['payout_reference' => 'SIM-1']);
        $this->actingAs($transfer->recipient->user)
            ->post("/recipient/transfers/{$transfer->id}/confirm");

        $this->assertSame('completed', $transfer->fresh()->status);
    }

    public function test_cancel_releases_the_balance(): void
    {
        $transfer = $this->createAndPay();

        $this->actingAs($transfer->sender)->post("/sender/transfers/{$transfer->id}/cancel");

        $this->assertSame('cancelled', $transfer->fresh()->status);
        $this->assertEquals(5000000, Cashier::find($transfer->cashier_id)->balance);
    }

    public function test_cannot_send_twice(): void
    {
        $transfer = $this->createAndPay();
        $url = "/cashier/transfers/{$transfer->id}/send";

        $this->actingAs($transfer->cashier->user)->post($url, ['payout_reference' => 'SIM-1']);
        $this->actingAs($transfer->cashier->user)->post($url, ['payout_reference' => 'SIM-2'])
            ->assertSessionHasErrors('status');

        $this->assertSame('SIM-1', $transfer->fresh()->payout_reference);
    }

    public function test_another_cashier_cannot_send(): void
    {
        $transfer = $this->createAndPay();
        $other = Cashier::where('id', '!=', $transfer->cashier_id)->first()->user;

        $this->actingAs($other)
            ->post("/cashier/transfers/{$transfer->id}/send", ['payout_reference' => 'X'])
            ->assertForbidden();
    }
}
