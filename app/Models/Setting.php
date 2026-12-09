<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    /** Price of any A → B route: max(min, base + km × perKm) × vehicle factor */
    public const ROUTE_TARIFF_DEFAULTS = ['base' => 3000, 'perKm' => 250, 'min' => 5000, 'roadFactor' => 1.3];

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::find($key)?->value ?? $default;
    }

    public static function routeTariff(): array
    {
        return array_merge(self::ROUTE_TARIFF_DEFAULTS, static::get('route_tariff', []));
    }
}
