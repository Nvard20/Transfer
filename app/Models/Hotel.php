<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    protected $fillable = ['name', 'zone_id', 'address', 'stars', 'is_partner', 'phone', 'email'];

    protected function casts(): array
    {
        return ['stars' => 'integer', 'is_partner' => 'boolean'];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
