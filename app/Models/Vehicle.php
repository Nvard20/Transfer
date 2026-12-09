<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasTranslations;

    public const ICONS = ['sedan', 'minivan', 'bus'];

    protected $fillable = ['name', 'description', 'icon', 'passengers', 'luggage', 'factor', 'active', 'sort'];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'passengers' => 'integer',
            'luggage' => 'integer',
            'factor' => 'float',
            'active' => 'boolean',
        ];
    }
}
