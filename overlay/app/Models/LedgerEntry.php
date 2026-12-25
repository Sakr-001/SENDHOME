<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LedgerEntry extends Model
{
    protected $fillable = ['transfer_id', 'account', 'amount'];

    public function transfer()
    {
        return $this->belongsTo(Transfer::class);
    }
}
