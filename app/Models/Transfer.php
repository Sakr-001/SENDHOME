<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    protected $fillable = [
        'reference', 'sender_id', 'recipient_id', 'cashier_id', 'usd_cents', 'rate_piasters',
        'egp_gross', 'platform_fee', 'cashier_fee', 'egp_net', 'payout_reference', 'status',
    ];

    public const LABELS = [
        'created' => 'Awaiting payment',
        'usd_received' => 'Looking for a cashier',
        'assigned' => 'Cashier accepted',
        'sent' => 'Sent to wallet',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient()
    {
        return $this->belongsTo(Recipient::class);
    }

    public function cashier()
    {
        return $this->belongsTo(Cashier::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(StatusLog::class);
    }

    public function ledgerEntries()
    {
        return $this->hasMany(LedgerEntry::class);
    }
}
