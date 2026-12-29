<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoSchedule extends Model
{
    protected $fillable = [
        'date',
        'max_catering_slot',
        'max_snack_slot',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'max_catering_slot' => 'integer',
            'max_snack_slot' => 'integer',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'penuh' => 'Terkunci Penuh',
            'hampir_penuh' => 'Hampir Penuh',
            default => 'Tersedia',
        };
    }
}
