<?php

namespace App\Http\Controllers;

use App\Models\PoultryBatch;
use App\Models\PoultryDailyActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class PoultryDailyActivityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // নির্দিষ্ট Batch-এর সব দৈনিক হিসাব
    public function index(PoultryBatch $batch)
    {
        $activities = $batch->dailyActivities()->latest('activity_date')->paginate(15);
        return view('poultry_daily_activities.index', compact('batch', 'activities'));
    }

    public function create(PoultryBatch $batch)
    {
        // আজকের দিনের আগের ডেটা বের করে Opening Birds বের করা
        $latestActivity = $batch->dailyActivities()->latest('activity_date')->first();
        $openingBirds = $latestActivity ? $latestActivity->closing_birds : $batch->opening_birds;
        
        $liveBirds = InventoryItem::where('item_code', 'BIRD-LIVE-001')->first();
$availableBirds = $liveBirds ? (float) $liveBirds->current_stock : 0;

return view('poultry_daily_activities.create', compact('batch', 'openingBirds', 'availableBirds'));
    }

    public function store(Request $request, PoultryBatch $batch)
{
    $data = $request->validate([
        'activity_date' => 'required|date',
        'mortality'     => 'required|integer|min:0',
        'culling'       => 'required|integer|min:0',
        'transfer_in'   => 'required|integer|min:0',
        'transfer_out'  => 'required|integer|min:0',
        'notes'         => 'nullable|string',
    ]);

    // Opening birds আগের হিসাব
    $latestActivity = $batch->dailyActivities()->latest('activity_date')->first();
    $openingBirds = $latestActivity ? $latestActivity->closing_birds : $batch->opening_birds;

    // Business Rule
    $closingBirds = $openingBirds - $data['mortality'] - $data['culling'] + $data['transfer_in'] - $data['transfer_out'];

    if ($closingBirds < 0) {
        return back()->withErrors(['mortality' => 'Closing birds cannot be negative.'])->withInput();
    }

    $data['batch_id']      = $batch->id;
    $data['closing_birds'] = $closingBirds;
    $data['recorded_by']   = Auth::id();

    try {
        DB::transaction(function () use ($data, $batch) {
            // ১. Daily activity save
            PoultryDailyActivity::create($data);

            // ২. Live Birds stock আপডেট
                $liveBirds = InventoryItem::where('item_code', 'BIRD-LIVE-001')->first();

                if ($liveBirds) {
                    $deathsCount = $data['mortality'] + $data['culling'];
                    $netChange = $data['transfer_in'] - $data['transfer_out'] - $deathsCount;

                    if ($netChange != 0) {
                        $stockBefore = $liveBirds->current_stock;
                        $avgCost     = $liveBirds->average_cost;   // 👈 average cost

                        if ($netChange > 0) {
                            // Stock বাড়বে (transfer_in বেশি)
                            $liveBirds->addStock($netChange, $avgCost);
                        } else {
                            // Stock কমবে (mortality, culling, transfer_out)
                            $liveBirds->removeStock(abs($netChange));
                        }

                        StockMovement::create([
                            'inventory_item_id' => $liveBirds->id,
                            'farm_id'           => $batch->farm_id,
                            'movement_date'     => $data['activity_date'],
                            'movement_type'     => $netChange > 0 ? 'in' : 'out',
                            'quantity'          => abs($netChange),
                            'unit_price'        => $avgCost,        // 👈 average cost
                            'total_value'       => abs($netChange) * $avgCost,
                            'stock_before'      => $stockBefore,
                            'stock_after'       => $liveBirds->fresh()->current_stock,
                            'reference_type'    => 'poultry_daily_activity',
                            'reference_no'      => $batch->batch_code,
                            'notes'             => "Mort={$data['mortality']}, Cull={$data['culling']}, TrIn={$data['transfer_in']}, TrOut={$data['transfer_out']}",
                            'recorded_by'       => Auth::id(),
                        ]);
                    }
                }
        });
    } catch (\Exception $e) {
        return back()->withErrors(['error' => $e->getMessage()])->withInput();
    }

    return redirect()->route('poultry-batches.daily.index', $batch)
        ->with('success', 'Daily activity recorded! Live Birds stock updated.');
}
    public function destroy(PoultryDailyActivity $activity)
    {
        $batchId = $activity->batch_id;
        $activity->delete();

        return redirect()->route('poultry-batches.daily.index', $batchId)
            ->with('success', 'Daily activity deleted successfully!');
    }
}