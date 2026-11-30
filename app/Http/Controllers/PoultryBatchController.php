<?php

namespace App\Http\Controllers;

use App\Models\PoultryBatch;
use App\Models\Farm;
use App\Models\Section;
use App\Models\CostCentre;
use Illuminate\Http\Request;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PoultryBatchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $batches = PoultryBatch::with(['farm', 'section'])->latest()->paginate(10);
        return view('poultry_batches.index', compact('batches'));
    }

    public function create()
    {
        $farms       = Farm::where('status', 'active')->get();
        $sections    = Section::where('status', 'active')->get();
        $costCentres = CostCentre::where('status', 'active')->get();
        $liveBirds = InventoryItem::where('item_code', 'BIRD-LIVE-001')->first();
$availableBirds = $liveBirds ? (float) $liveBirds->current_stock : 0;
$liveBirdCost = $liveBirds ? (float) $liveBirds->purchase_price : 100;

return view('poultry_batches.create', compact('farms', 'sections', 'costCentres', 'availableBirds', 'liveBirdCost'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'farm_id'         => 'required|exists:farms,id',
        'section_id'      => 'required|exists:sections,id',
        'cost_centre_id'  => 'nullable|exists:cost_centres,id',
        'batch_code'      => 'required|string|max:60|unique:poultry_batches,batch_code',
        'bird_type'       => 'required|string|max:60',
        'breed'           => 'nullable|string|max:100',
        'opening_birds'   => 'required|integer|min:1',
        'placement_date'  => 'required|date',
        'source_supplier' => 'nullable|string|max:150',
        'status'          => 'required|string|max:30',
        'notes'           => 'nullable|string',
        'per_bird_cost'   => 'required|numeric|min:0',   // 👈 নতুন
    ]);

    try {
        DB::transaction(function () use ($data) {
            // ১. Batch তৈরি (per_bird_cost বাদ দিয়ে)
            $batchData = $data;
            unset($batchData['per_bird_cost']);  // 👈 batch টেবিলে নেই

            $batch = PoultryBatch::create($batchData);

            // ২. Live Birds stock-এ In
            $liveBirds = InventoryItem::where('item_code', 'BIRD-LIVE-001')->first();

            if ($liveBirds) {
                $stockBefore = $liveBirds->current_stock;
                $unitPrice   = $data['per_bird_cost'];   // 👈 form থেকে নেওয়া
                $totalValue  = $data['opening_birds'] * $unitPrice;

                // Stock add with weighted average
                $liveBirds->addStock($data['opening_birds'], $unitPrice);

                // Stock Movement
                StockMovement::create([
                    'inventory_item_id' => $liveBirds->id,
                    'farm_id'           => $data['farm_id'],
                    'movement_date'     => $data['placement_date'],
                    'movement_type'     => 'in',
                    'quantity'          => $data['opening_birds'],
                    'unit_price'        => $unitPrice,
                    'total_value'       => $totalValue,
                    'stock_before'      => $stockBefore,
                    'stock_after'       => $liveBirds->fresh()->current_stock,
                    'reference_type'    => 'poultry_batch',
                    'reference_no'      => $batch->batch_code,
                    'notes'             => "Batch: {$data['opening_birds']} birds ({$data['bird_type']}) @ {$unitPrice} BDT/piece",
                    'recorded_by'       => Auth::id(),
                ]);
            }
        });
    } catch (\Exception $e) {
        return back()->withErrors(['error' => $e->getMessage()])->withInput();
    }

    return redirect()->route('poultry-batches.index')
        ->with('success', 'Batch created successfully! Live Birds stock updated.');
}
    public function edit(PoultryBatch $poultryBatch)
    {
        $farms       = Farm::where('status', 'active')->get();
        $sections    = Section::where('status', 'active')->get();
        $costCentres = CostCentre::where('status', 'active')->get();
        return view('poultry_batches.edit', compact('poultryBatch', 'farms', 'sections', 'costCentres'));
    }

    public function update(Request $request, PoultryBatch $poultryBatch)
    {
        $data = $request->validate([
            'farm_id'         => 'required|exists:farms,id',
            'section_id'      => 'required|exists:sections,id',
            'cost_centre_id'  => 'nullable|exists:cost_centres,id',
            'batch_code'      => 'required|string|max:60|unique:poultry_batches,batch_code,' . $poultryBatch->id,
            'bird_type'       => 'required|string|max:60',
            'breed'           => 'nullable|string|max:100',
            'opening_birds'   => 'required|integer|min:1',
            'placement_date'  => 'required|date',
            'source_supplier' => 'nullable|string|max:150',
            'status'          => 'required|string|max:30',
            'notes'           => 'nullable|string',
        ]);

        $poultryBatch->update($data);

        return redirect()->route('poultry-batches.index')->with('success', 'Poultry batch updated successfully!');
    }

    public function destroy(PoultryBatch $poultryBatch)
    {
        $poultryBatch->delete();
        return redirect()->route('poultry-batches.index')->with('success', 'Poultry batch deleted successfully!');
    }
}