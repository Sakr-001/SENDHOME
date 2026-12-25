<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // role and is_active are left out on purpose, so a form can never set them
    protected $fillable = ['name', 'email', 'phone', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean'];
    }

    /** Recipients this sender added. */
    public function recipients()
    {
        return $this->hasMany(Recipient::class, 'sender_id');
    }

    /** Recipient records that belong to this login. */
    public function recipientProfiles()
    {
        return $this->hasMany(Recipient::class, 'user_id');
    }

    public function cashier()
    {
        return $this->hasOne(Cashier::class);
    }

    public function sentTransfers()
    {
        return $this->hasMany(Transfer::class, 'sender_id');
    }
}
