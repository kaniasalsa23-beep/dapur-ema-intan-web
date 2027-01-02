<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionBatch extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'supplier_id',
        'batch_code',
        'prod_date',
        'exp_date',
        'qr_token',
        'passport_data',
    ];

    protected function casts(): array
    {
        return [
            'prod_date' => 'date',
            'exp_date' => 'date',
            'passport_data' => 'array',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
