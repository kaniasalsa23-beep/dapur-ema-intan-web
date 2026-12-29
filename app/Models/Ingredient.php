<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'unit',
        'unit_price',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'float',
            'updated_at' => 'datetime',
        ];
    }

    public function bomRecipes(): HasMany
    {
        return $this->hasMany(BomRecipe::class);
    }
}
