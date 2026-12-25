<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashier extends Model
{
    protected $fillable = ['user_id', 'balance', 'is_available'];

    protected $casts = ['balance' => 'integer', 'is_available' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }
}
