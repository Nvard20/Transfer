<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourPrice extends Model
{
    protected $fillable = ['tour_id', 'vehicle_id', 'price'];

    protected function casts(): array
    {
        return ['price' => 'integer'];
    }
}
