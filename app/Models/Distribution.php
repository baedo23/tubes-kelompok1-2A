<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribution extends Model
{
    protected $fillable = [
        'claim_id', 'courier_name', 'portions_delivered',
        'distributed_at', 'proof_photo', 'notes', 'status'
    ];

    protected $casts = ['distributed_at' => 'datetime'];

    public function claim(): BelongsTo
    {
        return $this->belongsTo(Claim::class);
    }
}