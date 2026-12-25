<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['exchange_rate_piasters', 'platform_fee_bps', 'cashier_fee_bps'];
}
