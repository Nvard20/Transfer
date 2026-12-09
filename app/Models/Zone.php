<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zone extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'lat', 'lng', 'radius_km', 'active', 'sort'];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'lat' => 'float',
            'lng' => 'float',
            'radius_km' => 'float',
            'active' => 'boolean',
        ];
    }

    public function hotels(): HasMany
    {
        return $this->hasMany(Hotel::class);
    }
}
