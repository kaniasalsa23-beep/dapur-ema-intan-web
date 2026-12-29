<?php

namespace App\Models;

use App\Support\ProductCatalogMeta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'code',
        'name',
        'price',
        'shelf_days',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'shelf_days' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function bomRecipes(): HasMany
    {
        return $this->hasMany(BomRecipe::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function marginAlerts(): HasMany
    {
        return $this->hasMany(MarginAlert::class);
    }

    public function productionBatches(): HasMany
    {
        return $this->hasMany(ProductionBatch::class);
    }

    public function getMetaAttribute(): array
    {
        return ProductCatalogMeta::forCode($this->code);
    }

    public function getUnitAttribute(): string
    {
        return $this->meta['unit'] ?? 'pack';
    }

    public function getShelfLabelAttribute(): string
    {
        return $this->meta['shelf_label'] ?? ($this->shelf_days . ' hari');
    }

    public function getOrderMethodLabelAttribute(): string
    {
        return $this->category?->order_method === 'ready_stock' ? 'Ready Stock' : 'Pre-Order';
    }

    public function getCategoryKeyAttribute(): string
    {
        return $this->category?->slug_key ?? 'kering';
    }

    /**
     * Hitung HPP bahan baku langsung dari bom_recipes x ingredients saat ini.
     */
    public function calculateMaterialCost(): float
    {
        $recipes = $this->relationLoaded('bomRecipes')
            ? $this->bomRecipes
            : $this->bomRecipes()->with('ingredient')->get();

        $sum = 0.0;
        foreach ($recipes as $recipe) {
            if ($recipe->ingredient) {
                $sum += ((float) $recipe->qty_per_unit) * ((float) $recipe->ingredient->unit_price);
            }
        }

        return round($sum, 2);
    }

    /**
     * Hitung total HPP per unit (bahan baku + biaya konversi/tenaga kerja & bahan bakar).
     */
    public function calculateUnitHpp(): float
    {
        $material = $this->calculateMaterialCost();
        if ($material <= 0) {
            return round(((float) $this->price) * 0.70, 2);
        }

        $overhead = $this->meta['conversion_per_unit'] ?? round($material * 0.26887, 2);
        return round($material + $overhead, 2);
    }
}
