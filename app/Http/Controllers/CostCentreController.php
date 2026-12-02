<?php

namespace App\Http\Controllers;

use App\Models\CostCentre;
use App\Models\CostCentreExpense;
use App\Models\Farm;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CostCentreController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = CostCentre::with(['farm', 'section']);

        // Filters
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('centre_name', 'like', '%' . $request->search . '%')
                  ->orWhere('centre_code', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('centre_type')) {
            $query->where('centre_type', $request->centre_type);
        }
        if ($request->filled('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $costCentres = $query->latest()->paginate(15);

        // Load actual costs for each
        $costCentres->getCollection()->transform(function ($centre) {
            $centre->actual_cost_val = $centre->actual_cost;
            $centre->budget_used_pct = $centre->budget_used_percent;
            return $centre;
        });

        // Summary
        $totalBudget = CostCentre::sum('monthly_budget');
        $totalActual = CostCentreExpense::sum('amount');
        $activeCount = CostCentre::where('status', 'active')->count();
        $totalCount  = CostCentre::count();

        $farms = Farm::where('status', 'active')->get();

        return view('cost_centres.index', compact(
            'costCentres', 'totalBudget', 'totalActual', 'activeCount', 'totalCount', 'farms'
        ));
    }

    public function create()
    {
        $farms    = Farm::where('status', 'active')->get();
        $sections = Section::where('status', 'active')->get();

        // Auto-generate code
        $last = CostCentre::orderBy('id', 'desc')->first();
        $nextNum = $last ? $last->id + 1 : 1;
        $autoCode = 'CC-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        return view('cost_centres.create', compact('farms', 'sections', 'autoCode'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'farm_id'            => 'required|exists:farms,id',
            'section_id'         => 'nullable|exists:sections,id',
            'centre_code'        => 'required|string|max:50|unique:cost_centres,centre_code',
            'centre_name'        => 'required|string|max:150',
            'centre_type'        => 'required|string|max:50',
            'monthly_budget'     => 'nullable|numeric|min:0',
            'budget_period'      => 'nullable|string|max:20',
            'responsible_person' => 'nullable|string|max:150',
            'description'        => 'nullable|string',
            'status'             => 'required|string|max:30',
        ]);

        $data['monthly_budget'] = $data['monthly_budget'] ?? 0;
        $data['budget_period']  = $data['budget_period'] ?? 'monthly';

        CostCentre::create($data);

        return redirect()->route('cost-centres.index')
            ->with('success', 'Cost Centre created successfully!');
    }

    public function show(CostCentre $costCentre)
    {
        $costCentre->load(['farm', 'section']);
        $expenses = $costCentre->expenses()->latest('expense_date')->paginate(20);

        return view('cost_centres.show', compact('costCentre', 'expenses'));
    }

    public function edit(CostCentre $costCentre)
    {
        $farms    = Farm::where('status', 'active')->get();
        $sections = Section::where('status', 'active')->get();

        return view('cost_centres.edit', compact('costCentre', 'farms', 'sections'));
    }

    public function update(Request $request, CostCentre $costCentre)
    {
        $data = $request->validate([
            'farm_id'            => 'required|exists:farms,id',
            'section_id'         => 'nullable|exists:sections,id',
            'centre_code'        => 'required|string|max:50|unique:cost_centres,centre_code,' . $costCentre->id,
            'centre_name'        => 'required|string|max:150',
            'centre_type'        => 'required|string|max:50',
            'monthly_budget'     => 'nullable|numeric|min:0',
            'budget_period'      => 'nullable|string|max:20',
            'responsible_person' => 'nullable|string|max:150',
            'description'        => 'nullable|string',
            'status'             => 'required|string|max:30',
        ]);

        $costCentre->update($data);

        return redirect()->route('cost-centres.index')
            ->with('success', 'Cost Centre updated successfully!');
    }

    public function destroy(CostCentre $costCentre)
    {
        $costCentre->delete();
        return redirect()->route('cost-centres.index')
            ->with('success', 'Cost Centre deleted!');
    }

    /**
     * Store new expense
     */
    public function storeExpense(Request $request, CostCentre $costCentre)
    {
        $data = $request->validate([
            'expense_date'  => 'required|date',
            'expense_type'  => 'required|string|max:50',
            'amount'        => 'required|numeric|min:0.01',
            'description'   => 'nullable|string',
            'reference_no'  => 'nullable|string|max:100',
        ]);

        $data['cost_centre_id'] = $costCentre->id;
        $data['farm_id']        = $costCentre->farm_id;
        $data['recorded_by']    = Auth::id();

        CostCentreExpense::create($data);

        return redirect()->route('cost-centres.show', $costCentre)
            ->with('success', 'Expense added! Amount: ' . number_format($data['amount'], 2) . ' BDT');
    }

    /**
     * Delete expense
     */
    public function destroyExpense(CostCentreExpense $expense)
    {
        $costCentreId = $expense->cost_centre_id;
        $expense->delete();

        return redirect()->route('cost-centres.show', $costCentreId)
            ->with('success', 'Expense deleted!');
    }
}