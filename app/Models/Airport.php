<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    use HasTranslations;

    protected $fillable = ['code', 'name', 'active'];

    protected function casts(): array
    {
        return ['name' => 'array', 'active' => 'boolean'];
    }
}
