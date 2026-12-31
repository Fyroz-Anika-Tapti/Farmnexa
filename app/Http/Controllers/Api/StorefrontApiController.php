<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\EggPrice;
use App\Models\EggProduction;
use App\Models\EggSale;
use App\Models\MilkProcessing;
use App\Models\MilkProduction;
use App\Models\PoultryBatch;
use App\Models\PoultryPrice;
use App\Models\PoultrySale;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StorefrontApiController extends Controller
{
    public function categories()
    {
        return response()->json([
            'categories' => ['Cattle', 'Poultry', 'Eggs', 'Dairy Products'],
        ]);
    }

    public function products(Request $request)
    {
        $category = $request->filled('category')
            ? trim((string) $request->input('category'))
            : 'All';
        $search = trim((string) $request->input('search'));

        return response()->json([
            'products' => $this->getStorefrontProducts($category, $search),
        ]);
    }

    public function show(string $product)
    {
        $products = collect()
            ->concat($this->cattleProducts())
            ->concat($this->poultryProducts())
            ->concat($this->eggProducts())
            ->concat($this->dairyProducts());

        $productData = $products->firstWhere('id', $product);

        if (!$productData) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        return response()->json([
            'product' => $productData,
        ]);
    }

    public function getStorefrontProducts(string $category = 'All', string $search = ''): array
    {
        $products = collect();

        if (in_array($category, ['All', 'Cattle'], true)) {
            $products = $products->concat($this->cattleProducts());
        }
        if (in_array($category, ['All', 'Poultry'], true)) {
            $products = $products->concat($this->poultryProducts());
        }
        if (in_array($category, ['All', 'Eggs'], true)) {
            $products = $products->concat($this->eggProducts());
        }
        if (in_array($category, ['All', 'Dairy Products', 'Dairy'], true)) {
            $products = $products->concat($this->dairyProducts());
        }

        if ($search !== '') {
            $needle = strtolower($search);
            $products = $products->filter(fn (array $product) =>
                str_contains(strtolower($product['name']), $needle)
                || str_contains(strtolower($product['description'] ?? ''), $needle)
            );
        }

        return $products->values()->all();
    }

    private function cattleProducts(): array
    {
        return Animal::query()
            ->where('status', 'active')
            ->whereRaw('LOWER(animal_type) = ?', ['cattle'])
            ->with('sale')
            ->latest('id')
            ->get()
            ->map(function (Animal $animal) {
                $latestSale = $animal->sale;
                $price = $latestSale?->selling_price ?: $animal->purchase_value;

                return [
                    'id' => 'cattle-' . $animal->id,
                    'code' => $animal->animal_code,
                    'name' => trim($animal->breed ?: $animal->animal_type . ' ' . $animal->animal_code),
                    'category' => 'Cattle',
                    'price' => (float) ($price ?? 0),
                    'stock' => 1,
                    'unit' => 'piece',
                    'description' => $animal->notes ?: 'Farm cattle available for sale.',
                    'image' => '/electro/img/product-8.png',
                    'badge' => null,
                    'type' => 'All Products',
                    'featured' => false,
                ];
            })
            ->all();
    }

    private function poultryProducts(): array
    {
        return PoultryBatch::query()
            ->where('status', 'active')
            ->latest('id')
            ->get()
            ->map(function (PoultryBatch $batch) {
                $soldPieces = PoultrySale::query()
                    ->where('batch_id', $batch->id)
                    ->where('sale_type', 'piece')
                    ->sum('quantity');
                $stock = max(0, (float) $batch->opening_birds - (float) $soldPieces);
                $price = PoultryPrice::latestFor($batch->bird_type)?->price_per_piece ?: 0;

                return [
                    'id' => 'poultry-' . $batch->id,
                    'code' => $batch->batch_code,
                    'name' => trim($batch->breed ?: $batch->bird_type),
                    'category' => 'Poultry',
                    'price' => (float) $price,
                    'stock' => $stock,
                    'unit' => 'piece',
                    'description' => $batch->notes ?: 'Fresh poultry from the farm.',
                    'image' => '/electro/img/product-5.png',
                    'badge' => null,
                    'type' => 'All Products',
                    'featured' => false,
                ];
            })
            ->filter(fn (array $product) => $product['stock'] > 0)
            ->values()
            ->all();
    }

    private function eggProducts(): array
    {
        $productions = EggProduction::query()
            ->where('saleable_eggs', '>', 0)
            ->get()
            ->groupBy(fn (EggProduction $production) =>
                trim($production->egg_type ?: 'Egg')
            );

        $products = [];

        foreach ($productions as $eggType => $items) {
            $stock = (float) $items->sum('saleable_eggs');

            foreach (EggSale::query()
                ->whereIn('egg_type', [$eggType, strtolower($eggType)])
                ->get() as $sale) {
                $quantity = (float) $sale->quantity;
                if ($sale->sale_unit === 'tray') {
                    $quantity *= 30;
                } elseif ($sale->sale_unit === 'dozen') {
                    $quantity *= 12;
                }
                $stock -= $quantity;
            }

            if ($stock <= 0) {
                continue;
            }

            $priceRecord = EggPrice::latestFor($eggType)
                ?: EggPrice::latestFor(strtolower($eggType));
            $price = $priceRecord?->rate_per_piece ?: 0;

            $products[] = [
                'id' => 'eggs-' . Str::slug($eggType),
                'code' => 'EGG-' . Str::upper(Str::slug($eggType, '-')),
                'name' => $eggType,
                'category' => 'Eggs',
                'price' => (float) $price,
                'stock' => $stock,
                'unit' => 'piece',
                'description' => 'Fresh eggs produced on the farm.',
                'image' => '/electro/img/product-4.png',
                'badge' => null,
                'type' => 'All Products',
                'featured' => false,
            ];
        }

        return $products;
    }

    private function dairyProducts(): array
    {
        $products = [];

        $freshMilkStock = (float) MilkProduction::query()->sum('saleable_liters');
        $milkUsedForProcessing = (float) MilkProcessing::query()->sum('input_milk_liters');
        $freshMilkStock = max(0, $freshMilkStock - $milkUsedForProcessing);

        if ($freshMilkStock > 0) {
            $costPerLiter = (float) (MilkProduction::query()
                ->where('saleable_liters', '>', 0)
                ->latest('production_date')
                ->value('cost_per_liter') ?? 0);

            $products[] = [
                'id' => 'dairy-fresh-milk',
                'code' => 'MILK-RAW',
                'name' => 'Fresh Milk',
                'category' => 'Dairy Products',
                'price' => $costPerLiter,
                'stock' => $freshMilkStock,
                'unit' => 'liter',
                'description' => 'Fresh milk available from the farm.',
                'image' => '/electro/img/product-3.png',
                'badge' => null,
                'type' => 'All Products',
                'featured' => true,
            ];
        }

        foreach (MilkProcessing::query()->latest('processing_date')->get()->groupBy('product_name') as $name => $items) {
            $stock = (float) $items->sum('output_quantity');
            $latest = $items->first();

            if ($stock <= 0) {
                continue;
            }

            $products[] = [
                'id' => 'dairy-' . Str::slug((string) $name),
                'code' => 'DAIRY-' . Str::upper(Str::slug((string) $name, '-')),
                'name' => (string) $name,
                'category' => 'Dairy Products',
                'price' => (float) ($latest->selling_price_per_unit ?? 0),
                'stock' => $stock,
                'unit' => $latest->unit ?: 'piece',
                'description' => $latest->notes ?: 'Dairy product processed on the farm.',
                'image' => '/electro/img/product-7.png',
                'badge' => null,
                'type' => 'All Products',
                'featured' => false,
            ];
        }

        return $products;
    }
}
