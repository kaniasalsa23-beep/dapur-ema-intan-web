<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\MarginAlert;
use App\Models\Product;
use App\Support\ProductCatalogMeta;

class MarginMonitorService
{
    public const THRESHOLD = ProductCatalogMeta::MARGIN_THRESHOLD;

    /**
     * Evaluasi ulang seluruh produk yang memakai bahan baku yang baru diperbarui.
     * Jika margin turun di bawah 25%, buat record baru di margin_alerts.
     *
     * @return array<int, MarginAlert>
     */
    public function evaluateAfterIngredientUpdate(Ingredient $ingredient, float $oldPrice, float $newPrice): array
    {
        $products = Product::with(['bomRecipes.ingredient', 'category'])
            ->whereHas('bomRecipes', fn ($q) => $q->where('ingredient_id', $ingredient->id))
            ->get();

        $createdAlerts = [];

        foreach ($products as $product) {
            $price = (float) $product->price;
            if ($price <= 0) {
                continue;
            }

            $newHpp = $product->calculateUnitHpp();
            $recipe = $product->bomRecipes->firstWhere('ingredient_id', $ingredient->id);
            $qtyPerUnit = (float) ($recipe?->qty_per_unit ?? 0);
            $oldHpp = max(0, $newHpp - ($qtyPerUnit * ($newPrice - $oldPrice)));

            $oldMargin = round((($price - $oldHpp) / $price) * 100, 1);
            $newMargin = round((($price - $newHpp) / $price) * 100, 1);

            if ($newMargin < self::THRESHOLD) {
                $targetPrice = (int) (ceil(($newHpp / (1 - 0.27)) / 500) * 500);
                $bundlePrice = $targetPrice + 18000;
                $bundleHpp = $newHpp + 12500;
                $bundleMargin = round((($bundlePrice - $bundleHpp) / $bundlePrice) * 100, 1);

                $recommendation = sprintf(
                    'Kenaikan harga %s (%s -> %s/%s) menurunkan margin %s dari %s menjadi %s. Opsi (a) Sesuaikan harga jual ke %s/%s (margin pulih ~27,0%%) atau Opsi (b) Bundling dengan Opak Asin seharga %s (margin gabungan ~%s).',
                    $ingredient->name,
                    ProductCatalogMeta::rupiah($oldPrice),
                    ProductCatalogMeta::rupiah($newPrice),
                    $ingredient->unit,
                    $product->name,
                    ProductCatalogMeta::percent($oldMargin),
                    ProductCatalogMeta::percent($newMargin),
                    ProductCatalogMeta::rupiah($targetPrice),
                    $product->unit,
                    ProductCatalogMeta::rupiah($bundlePrice),
                    ProductCatalogMeta::percent($bundleMargin)
                );

                $createdAlerts[] = MarginAlert::create([
                    'product_id' => $product->id,
                    'old_margin' => max(-99.9, min(99.9, $oldMargin)),
                    'new_margin' => max(-99.9, min(99.9, $newMargin)),
                    'ai_recommendation' => $recommendation,
                    'detected_at' => now(),
                ]);
            }
        }

        return $createdAlerts;
    }
}
