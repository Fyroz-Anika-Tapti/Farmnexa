<?php

namespace App\Services;

use App\Http\Controllers\Api\StorefrontApiController;
use App\Models\Animal;
use App\Models\EggProduction;
use App\Models\MilkProcessing;
use App\Models\MilkProduction;
use App\Models\PoultryBatch;
use App\Models\PoultrySale;
use App\Models\Product;
use App\Models\SalesInvoice;
use Illuminate\Support\Str;

class OrderStockService
{
    public function deduct(string $id, float $quantity): void
    {
        if (str_starts_with($id, 'cattle-')) {
            $animal = Animal::lockForUpdate()->find((int) substr($id, 7));
            if (!$animal || $animal->status !== 'active') throw new \RuntimeException('This cattle item is no longer available.');
            $animal->update(['status' => 'sold']);
            return;
        }
        if (str_starts_with($id, 'poultry-')) {
            $batch = PoultryBatch::lockForUpdate()->find((int) substr($id, 8));
            if (!$batch) throw new \RuntimeException('This poultry item is no longer available.');
            $sold = PoultrySale::where('batch_id', $batch->id)->where('sale_type', 'piece')->sum('quantity');
            if ($quantity > max(0, (float) $batch->opening_birds - (float) $sold)) throw new \RuntimeException('Insufficient poultry stock.');
            $batch->decrement('opening_birds', $quantity);
            return;
        }
        if (str_starts_with($id, 'eggs-')) {
            $this->deductGrouped($id, $quantity, EggProduction::query()->where('saleable_eggs', '>', 0)->get(), 'egg_type', 'saleable_eggs', 'egg', 'Insufficient egg stock.');
            return;
        }
        if ($id === 'dairy-fresh-milk') {
            $this->deductRecords(MilkProduction::query()->where('saleable_liters', '>', 0)->orderBy('production_date')->get(), $quantity, 'saleable_liters', 'Insufficient fresh milk stock.');
            return;
        }
        if (str_starts_with($id, 'dairy-')) {
            $slug = substr($id, 6);
            $records = MilkProcessing::query()->where('output_quantity', '>', 0)->orderBy('processing_date')->get()->filter(fn ($r) => Str::slug((string) $r->product_name) === $slug);
            $this->deductRecords($records, $quantity, 'output_quantity', 'Insufficient dairy product stock.');
            return;
        }
        if (str_starts_with($id, 'product-')) {
            $product = Product::lockForUpdate()->find((int) substr($id, 8));
            if (!$product || (float) $product->current_stock < $quantity) throw new \RuntimeException('Insufficient product stock.');
            $product->decrement('current_stock', $quantity);
        }
    }

    public function restore(string $id, float $quantity): void
    {
        if (str_starts_with($id, 'cattle-')) {
            $animal = Animal::lockForUpdate()->find((int) substr($id, 7));
            if ($animal && $animal->status === 'sold') $animal->update(['status' => 'active']);
            return;
        }
        if (str_starts_with($id, 'poultry-')) {
            PoultryBatch::lockForUpdate()->find((int) substr($id, 8))?->increment('opening_birds', $quantity);
            return;
        }
        if (str_starts_with($id, 'eggs-')) {
            $record = EggProduction::lockForUpdate()->where('saleable_eggs', '>=', 0)->get()->first(fn ($r) => Str::slug((string) ($r->egg_type ?: 'egg')) === substr($id, 5));
            $record?->increment('saleable_eggs', $quantity);
            return;
        }
        if ($id === 'dairy-fresh-milk') {
            MilkProduction::lockForUpdate()->where('saleable_liters', '>=', 0)->orderBy('production_date')->first()?->increment('saleable_liters', $quantity);
            return;
        }
        if (str_starts_with($id, 'dairy-')) {
            $slug = substr($id, 6);
            $record = MilkProcessing::lockForUpdate()->where('output_quantity', '>=', 0)->orderBy('processing_date')->get()->first(fn ($r) => Str::slug((string) $r->product_name) === $slug);
            $record?->increment('output_quantity', $quantity);
            return;
        }
        if (str_starts_with($id, 'product-')) {
            Product::lockForUpdate()->find((int) substr($id, 8))?->increment('current_stock', $quantity);
        }
    }

    public function restoreInvoice(SalesInvoice $invoice): void
    {
        foreach ($invoice->lines()->get() as $line) {
            $id = $this->resolveLineId($line);
            if ($id) $this->restore($id, (float) $line->quantity);
        }
    }

    public function deductInvoice(SalesInvoice $invoice): void
    {
        foreach ($invoice->lines()->get() as $line) {
            $id = $this->resolveLineId($line);
            if ($id) $this->deduct($id, (float) $line->quantity);
        }
    }

    private function resolveLineId($line): ?string
    {
        if ($line->storefront_product_id) return $line->storefront_product_id;
        $catalog = collect((new StorefrontApiController())->getStorefrontProducts());
        $match = $catalog->first(fn ($p) => $p['name'] === $line->product_name && ($line->product_type ? $p['category'] === $line->product_type : true));
        return $match['id'] ?? null;
    }

    private function deductGrouped(string $id, float $quantity, $records, string $typeField, string $stockField, string $default, string $error): void
    {
        $needle = strtolower(substr($id, 5));
        $remaining = $quantity;
        foreach ($records->filter(fn ($r) => Str::slug((string) ($r->{$typeField} ?: $default)) === $needle) as $record) {
            $deduct = min((float) $record->{$stockField}, $remaining);
            $record->decrement($stockField, $deduct);
            $remaining -= $deduct;
            if ($remaining <= 0) break;
        }
        if ($remaining > 0) throw new \RuntimeException($error);
    }

    private function deductRecords($records, float $quantity, string $field, string $error): void
    {
        $remaining = $quantity;
        foreach ($records as $record) {
            $deduct = min((float) $record->{$field}, $remaining);
            $record->decrement($field, $deduct);
            $remaining -= $deduct;
            if ($remaining <= 0) break;
        }
        if ($remaining > 0) throw new \RuntimeException($error);
    }
}
