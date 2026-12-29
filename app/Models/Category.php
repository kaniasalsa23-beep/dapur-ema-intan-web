<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'order_method',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getSlugKeyAttribute(): string
    {
        return match (true) {
            str_contains(strtolower($this->name), 'kering') => 'kering',
            str_contains(strtolower($this->name), 'basah') => 'basah',
            default => 'catering',
        };
    }
}
