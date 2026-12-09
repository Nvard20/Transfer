<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tariff extends Model
{
    protected $fillable = ['airport_id', 'zone_id', 'vehicle_id', 'price'];

    protected function casts(): array
    {
        return ['price' => 'integer'];
    }
}
