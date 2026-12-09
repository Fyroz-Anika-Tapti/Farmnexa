<?php

namespace App\Http\Controllers;

use App\Models\ShedLeaseAgreement;
use App\Models\Farm;
use Illuminate\Http\Request;

class ShedLeaseAgreementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = ShedLeaseAgreement::with('farm');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('owner_name', 'like', '%' . $request->search . '%')
                  ->orWhere('owner_phone', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $agreements = $query->latest('agreement_date')->paginate(15);

        $totals = [
            'count'    => ShedLeaseAgreement::count(),
            'active'   => ShedLeaseAgreement::where('status', 'active')->count(),
            'animals'  => ShedLeaseAgreement::sum('total_animals'),
            'earnings' => ShedLeaseAgreement::all()->sum('my_total_earnings'),
        ];

        $farms = Farm::where('status', 'active')->get();

        return view('shed_leases.index', compact('agreements', 'totals', 'farms'));
    }

    public function create()
    {
        $farms = Farm::where('status', 'active')->get();
        return view('shed_leases.create', compact('farms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'farm_id'                => 'required|exists:farms,id',
            'owner_name'             => 'required|string|max:150',
            'owner_phone'            => 'nullable|string|max:30',
            'owner_address'          => 'nullable|string',
            'agreement_date'         => 'required|date',
            'percentage_rate'        => 'required|numeric|min:0|max:100',
            'provisional_fixed_cost' => 'required|numeric|min:0',
            'total_animals'          => 'required|integer|min:0',
            'start_date'             => 'required|date',
            'end_date'               => 'nullable|date|after_or_equal:start_date',
            'status'                 => 'required|string|max:30',
            'notes'                  => 'nullable|string',
        ]);

        ShedLeaseAgreement::create($data);

        return redirect()->route('shed-leases.index')
            ->with('success', 'Agreement created successfully!');
    }

    public function show(ShedLeaseAgreement $shedLease)
    {
        $shedLease->load(['farm', 'animals.expenses', 'animals.sale', 'sales']);
        return view('shed_leases.show', compact('shedLease'));
    }

    public function edit(ShedLeaseAgreement $shedLease)
    {
        $farms = Farm::where('status', 'active')->get();
        return view('shed_leases.edit', compact('shedLease', 'farms'));
    }

    public function update(Request $request, ShedLeaseAgreement $shedLease)
    {
        $data = $request->validate([
            'farm_id'                => 'required|exists:farms,id',
            'owner_name'             => 'required|string|max:150',
            'owner_phone'            => 'nullable|string|max:30',
            'owner_address'          => 'nullable|string',
            'agreement_date'         => 'required|date',
            'percentage_rate'        => 'required|numeric|min:0|max:100',
            'provisional_fixed_cost' => 'required|numeric|min:0',
            'total_animals'          => 'required|integer|min:0',
            'start_date'             => 'required|date',
            'end_date'               => 'nullable|date',
            'status'                 => 'required|string|max:30',
            'notes'                  => 'nullable|string',
        ]);

        $shedLease->update($data);

        return redirect()->route('shed-leases.index')
            ->with('success', 'Agreement updated!');
    }

    public function destroy(ShedLeaseAgreement $shedLease)
    {
        $shedLease->delete();
        return redirect()->route('shed-leases.index')
            ->with('success', 'Agreement deleted!');
    }

    public function report(ShedLeaseAgreement $shedLease)
    {
        $shedLease->load(['animals.expenses', 'sales']);
        return view('shed_leases.report', compact('shedLease'));
    }
}