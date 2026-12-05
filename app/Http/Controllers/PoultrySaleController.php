<?php

namespace App\Http\Controllers;

use App\Models\PoultrySale;
use App\Models\PoultryBatch;
use App\Models\PoultryPrice;
use App\Models\Farm;
use App\Models\CostCentre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\InventoryItem;
use App\Models\StockMovement;

class PoultrySaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = PoultrySale::with(['batch', 'costCentre']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('sale_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('from_date')) {
            $query->where('sale_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->where('sale_date', '<=', $request->to_date);
        }

        $sales = $query->latest('sale_date')->latest('id')->paginate(20);

        // Summary
        $summaryQuery = PoultrySale::query();
        if ($request->filled('from_date')) $summaryQuery->where('sale_date', '>=', $request->from_date);
        if ($request->filled('to_date')) $summaryQuery->where('sale_date', '<=', $request->to_date);
        if ($request->filled('status')) $summaryQuery->where('status', $request->status);

        $totals = [
            'total' => (clone $summaryQuery)->sum('total_amount'),
            'paid'  => (clone $summaryQuery)->sum('paid_amount'),
            'due'   => (clone $summaryQuery)->sum('due_amount'),
            'count' => (clone $summaryQuery)->count(),
        ];

        return view('poultry_sales.index', compact('sales', 'totals'));
    }

    public function create()
    {
        $batches = PoultryBatch::where('status', 'active')
            ->orderBy('batch_code')
            ->get();

        $costCentres = CostCentre::where('status', 'active')->get();
        $farms = Farm::where('status', 'active')->get();

        // Latest price for each bird type
        $latestPrices = PoultryPrice::orderBy('price_date', 'desc')
            ->get()
            ->groupBy('bird_type')
            ->map(fn($items) => $items->first());

        // Auto sale number
        $lastSale = PoultrySale::orderBy('id', 'desc')->first();
        $nextNum  = $lastSale ? $lastSale->id + 1 : 1;
        $saleNumber = 'PS-' . date('Ymd') . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        return view('poultry_sales.create', compact('batches', 'costCentres', 'farms', 'latestPrices', 'saleNumber'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'batch_id'        => 'required|exists:poultry_batches,id',
            'farm_id'         => 'required|exists:farms,id',
            'cost_centre_id'  => 'nullable|exists:cost_centres,id',
            'sale_number'     => 'required|string|max:50|unique:poultry_sales,sale_number',
            'sale_date'       => 'required|date',
            'sale_type'       => 'required|in:kg,piece',
            'quantity'        => 'required|numeric|min:0.01',
            'unit_price'      => 'required|numeric|min:0',
            'paid_amount'     => 'nullable|numeric|min:0',
            'customer_name'   => 'nullable|string|max:150',
            'customer_phone'  => 'nullable|string|max:30',
            'notes'           => 'nullable|string',
        ]);

        $total = $data['quantity'] * $data['unit_price'];
        $paid  = $data['paid_amount'] ?? 0;

        if ($paid > $total) {
            return back()->withErrors(['paid_amount' => 'Paid amount cannot exceed total.'])->withInput();
        }

        $due = $total - $paid;

        $status = 'unpaid';
        if ($paid >= $total) $status = 'paid';
        elseif ($paid > 0)   $status = 'partial';

        $data['total_amount'] = $total;
        $data['paid_amount']  = $paid;
        $data['due_amount']   = $due;
        $data['status']       = $status;
        $data['recorded_by']  = Auth::id();

        try {
    DB::transaction(function () use ($data, &$poultrySale) {
        // ১. Sale তৈরি
        $poultrySale = PoultrySale::create($data);

        // ২. Batch-এ birds কমা (sale_type = piece হলে)
        if ($data['sale_type'] === 'piece') {
            $batch = PoultryBatch::find($data['batch_id']);
            if ($batch) {
                $batch->decrement('opening_birds', $data['quantity']);
            }
        }

        // ৩. Live Birds Stock কমা (stock + batch দুটোই)
        $liveBirds = \App\Models\InventoryItem::where('item_code', 'BIRD-LIVE-001')->first();

        if ($liveBirds) {
            // stock কমাও
            $stockBefore = $liveBirds->current_stock;
            $avgCost     = $liveBirds->average_cost ?? 0;
            $saleQty     = $data['sale_type'] === 'piece' ? $data['quantity'] : $data['quantity'];

            $liveBirds->removeStock($saleQty);

            // Stock Movement
            \App\Models\StockMovement::create([
                'inventory_item_id' => $liveBirds->id,
                'farm_id'           => $data['farm_id'],
                'movement_date'     => $data['sale_date'],
                'movement_type'     => 'out',
                'quantity'          => $saleQty,
                'unit_price'        => $avgCost,
                'total_value'       => $saleQty * $avgCost,
                'stock_before'      => $stockBefore,
                'stock_after'       => $liveBirds->fresh()->current_stock,
                'reference_type'    => 'poultry_sale',
                'reference_no'      => $poultrySale->sale_number,
                'notes'             => 'Poultry Sale: ' . $data['sale_type'] . ' sale',
                'recorded_by'       => Auth::id(),
            ]);
        }
    });
} catch (\Exception $e) {
    return back()->withErrors(['error' => $e->getMessage()])->withInput();
}

        return redirect()->route('poultry-sales.index')
            ->with('success', 'Sale recorded! Total: ' . number_format($total, 2) . ' BDT');
    }

    public function show(PoultrySale $poultrySale)
    {
        $poultrySale->load(['batch', 'farm', 'costCentre', 'recordedBy']);
        return view('poultry_sales.show', compact('poultrySale'));
    }

    public function invoice(PoultrySale $poultrySale)
    {
        $poultrySale->load(['batch', 'farm', 'costCentre']);
        return view('poultry_sales.invoice', compact('poultrySale'));
    }

    public function destroy(PoultrySale $poultrySale)
    {
        $poultrySale->delete();
        return redirect()->route('poultry-sales.index')
            ->with('success', 'Sale deleted!');
    }

    public function addPayment(Request $request, PoultrySale $poultrySale)
{
    $data = $request->validate([
        'payment_date'   => 'required|date',
        'amount'         => 'required|numeric|min:0.01',
        'payment_method' => 'required|string|max:30',
        'reference_no'   => 'nullable|string|max:100',
    ]);

    $currentDue = $poultrySale->due_amount;

    if ($data['amount'] > $currentDue) {
        return back()->withErrors([
            'amount' => "Amount ({$data['amount']}) cannot exceed due ({$currentDue})"
        ]);
    }

    try {
        DB::transaction(function () use ($data, $poultrySale) {
            // Notes-এ payment history রাখব
            $existingNotes = $poultrySale->notes ?? '';
            $paymentRecord = json_encode([
                'date'      => $data['payment_date'],
                'amount'    => (float) $data['amount'],
                'method'    => $data['payment_method'],
                'reference' => $data['reference_no'] ?? null,
                'at'        => now()->toDateTimeString(),
            ]);

            $newNotes = "[[PAY:{$paymentRecord}]]\n" . $existingNotes;

            $newPaid = $poultrySale->paid_amount + $data['amount'];
            $newDue  = $poultrySale->due_amount - $data['amount'];

            if ($newDue <= 0) {
                $newDue = 0;
                $newStatus = 'paid';
            } else {
                $newStatus = 'partial';
            }

            $poultrySale->update([
                'paid_amount' => $newPaid,
                'due_amount'  => $newDue,
                'status'      => $newStatus,
                'notes'       => $newNotes,
            ]);
        });
    } catch (\Exception $e) {
        return back()->withErrors(['error' => $e->getMessage()]);
    }

    return redirect()->route('poultry-sales.show', $poultrySale)
        ->with('success', 'Payment received: ' . number_format($data['amount'], 2) . ' BDT');
}

}