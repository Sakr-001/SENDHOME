<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['transfer_id', 'status', 'changed_by'];

    public function transfer()
    {
        return $this->belongsTo(Transfer::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
