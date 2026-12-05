<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipient extends Model
{
    protected $fillable = ['user_id', 'organization_name', 'organization_type', 'beneficiary_count', 'address', 'is_verified'];
    protected $casts = ['is_verified' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function getTotalReceivedPortionsAttribute(): int
    {
        return (int) $this->claims()
            ->whereHas('distribution', fn($q) => $q->where('status', 'delivered'))
            ->sum('claimed_portions');
    }
}