<?php

namespace App\Http\Controllers;

use App\Models\EggSale;
use App\Models\EggPrice;
use App\Models\EggProduction;
use App\Models\PoultryBatch;
use App\Models\Farm;
use App\Models\CostCentre;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EggSaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = EggSale::with(['batch', 'costCentre']);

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

        $summaryQuery = EggSale::query();
        if ($request->filled('from_date')) $summaryQuery->where('sale_date', '>=', $request->from_date);
        if ($request->filled('to_date')) $summaryQuery->where('sale_date', '<=', $request->to_date);
        if ($request->filled('status')) $summaryQuery->where('status', $request->status);

        $totals = [
            'total' => (clone $summaryQuery)->sum('total_amount'),
            'paid'  => (clone $summaryQuery)->sum('paid_amount'),
            'due'   => (clone $summaryQuery)->sum('due_amount'),
            'count' => (clone $summaryQuery)->count(),
        ];

        return view('egg_sales.index', compact('sales', 'totals'));
    }

    public function create()
    {
        $batches = PoultryBatch::where('status', 'active')->orderBy('batch_code')->get();
        $costCentres = CostCentre::where('status', 'active')->get();
        $farms = Farm::where('status', 'active')->get();

        $latestPrices = EggPrice::orderBy('price_date', 'desc')
            ->get()
            ->groupBy('egg_type')
            ->map(fn($items) => $items->first());

        $lastSale = EggSale::orderBy('id', 'desc')->first();
        $nextNum  = $lastSale ? $lastSale->id + 1 : 1;
        $saleNumber = 'ES-' . date('Ymd') . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        return view('egg_sales.create', compact('batches', 'costCentres', 'farms', 'latestPrices', 'saleNumber'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'batch_id'        => 'nullable|exists:poultry_batches,id',
            'farm_id'         => 'required|exists:farms,id',
            'cost_centre_id'  => 'nullable|exists:cost_centres,id',
            'sale_number'     => 'required|string|max:50|unique:egg_sales,sale_number',
            'egg_type'        => 'required|string|max:60',
            'sale_date'       => 'required|date',
            'sale_unit'       => 'required|in:tray,dozen,piece',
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
            DB::transaction(function () use ($data) {
                $sale = EggSale::create($data);

                // Stock Movement (Eggs stock কমা)
                $eggItem = InventoryItem::where('category', 'Egg')->first();
                if ($eggItem) {
                    // Convert to pieces
                    $pieces = $data['quantity'];
                    if ($data['sale_unit'] === 'tray') $pieces *= 30;
                    elseif ($data['sale_unit'] === 'dozen') $pieces *= 12;

                    $stockBefore = $eggItem->current_stock;
                    $avgCost     = $eggItem->average_cost ?? 0;

                    $eggItem->removeStock($pieces);

                    StockMovement::create([
                        'inventory_item_id' => $eggItem->id,
                        'farm_id'           => $data['farm_id'],
                        'movement_date'     => $data['sale_date'],
                        'movement_type'     => 'out',
                        'quantity'          => $pieces,
                        'unit_price'        => $avgCost,
                        'total_value'       => $pieces * $avgCost,
                        'stock_before'      => $stockBefore,
                        'stock_after'       => $eggItem->fresh()->current_stock,
                        'reference_type'    => 'egg_sale',
                        'reference_no'      => $sale->sale_number,
                        'notes'             => 'Egg Sale: ' . $data['quantity'] . ' ' . $data['sale_unit'],
                        'recorded_by'       => Auth::id(),
                    ]);
                }
            });
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }

        return redirect()->route('egg-sales.index')
            ->with('success', 'Egg sale recorded! Total: ' . number_format($total, 2) . ' BDT');
    }

    public function show(EggSale $eggSale)
    {
        $eggSale->load(['batch', 'farm', 'costCentre', 'recordedBy']);
        return view('egg_sales.show', compact('eggSale'));
    }

    public function invoice(EggSale $eggSale)
    {
        $eggSale->load(['batch', 'farm']);
        return view('egg_sales.invoice', compact('eggSale'));
    }

    public function addPayment(Request $request, EggSale $eggSale)
    {
        $data = $request->validate([
            'payment_date'   => 'required|date',
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|max:30',
            'reference_no'   => 'nullable|string|max:100',
        ]);

        if ($data['amount'] > $eggSale->due_amount) {
            return back()->withErrors(['amount' => 'Amount exceeds due.']);
        }

        try {
            DB::transaction(function () use ($data, $eggSale) {
                $existingNotes = $eggSale->notes ?? '';
                $paymentRecord = json_encode([
                    'date'      => $data['payment_date'],
                    'amount'    => (float) $data['amount'],
                    'method'    => $data['payment_method'],
                    'reference' => $data['reference_no'] ?? null,
                    'at'        => now()->toDateTimeString(),
                ]);
                $newNotes = "[[PAY:{$paymentRecord}]]\n" . $existingNotes;

                $newPaid = $eggSale->paid_amount + $data['amount'];
                $newDue  = $eggSale->due_amount - $data['amount'];

                $status = $newDue <= 0 ? 'paid' : 'partial';
                $newDue = max(0, $newDue);

                $eggSale->update([
                    'paid_amount' => $newPaid,
                    'due_amount'  => $newDue,
                    'status'      => $status,
                    'notes'       => $newNotes,
                ]);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route('egg-sales.show', $eggSale)
            ->with('success', 'Payment received!');
    }

    public function destroy(EggSale $eggSale)
    {
        $eggSale->delete();
        return redirect()->route('egg-sales.index')->with('success', 'Sale deleted!');
    }
}