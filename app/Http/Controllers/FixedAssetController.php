<?php

namespace App\Http\Controllers;

use App\Models\FixedAsset;
use App\Models\Farm;
use App\Models\CostCentre;
use Illuminate\Http\Request;

class FixedAssetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = FixedAsset::with(['farm', 'costCentre']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('asset_name', 'like', '%' . $request->search . '%')
                  ->orWhere('asset_code', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('asset_type')) {
            $query->where('asset_type', $request->asset_type);
        }
        if ($request->filled('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assets = $query->latest('purchase_date')->paginate(15);

        $totals = [
            'cost'      => FixedAsset::sum('purchase_cost'),
            'current'   => FixedAsset::sum('current_value'),
            'depreciation' => FixedAsset::sum('purchase_cost') - FixedAsset::sum('current_value'),
            'count'     => FixedAsset::count(),
        ];

        $farms = Farm::where('status', 'active')->get();

        return view('fixed_assets.index', compact('assets', 'totals', 'farms'));
    }

    public function create()
    {
        $farms = Farm::where('status', 'active')->get();
        $costCentres = CostCentre::where('status', 'active')->get();

        $last = FixedAsset::orderBy('id', 'desc')->first();
        $nextNum = $last ? $last->id + 1 : 1;
        $autoCode = 'FA-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        return view('fixed_assets.create', compact('farms', 'costCentres', 'autoCode'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'farm_id'            => 'required|exists:farms,id',
            'cost_centre_id'     => 'nullable|exists:cost_centres,id',
            'asset_code'         => 'required|string|max:50|unique:fixed_assets,asset_code',
            'asset_name'         => 'required|string|max:150',
            'asset_type'         => 'required|string|max:50',
            'purchase_date'      => 'required|date',
            'purchase_cost'      => 'required|numeric|min:0',
            'salvage_value'      => 'nullable|numeric|min:0',
            'useful_life_years'  => 'required|integer|min:1',
            'depreciation_rate'  => 'nullable|numeric|min:0|max:100',
            'description'        => 'nullable|string',
            'status'             => 'required|string|max:30',
        ]);

        $data['salvage_value'] = $data['salvage_value'] ?? 0;
        $data['depreciation_rate'] = $data['depreciation_rate'] ?? 10;
        $data['current_value'] = $data['purchase_cost']; // শুরুতে full value

        FixedAsset::create($data);

        return redirect()->route('fixed-assets.index')
            ->with('success', 'Fixed Asset created successfully!');
    }

    public function show(FixedAsset $fixedAsset)
    {
        $fixedAsset->load(['farm', 'costCentre']);
        return view('fixed_assets.show', compact('fixedAsset'));
    }

    public function edit(FixedAsset $fixedAsset)
    {
        $farms = Farm::where('status', 'active')->get();
        $costCentres = CostCentre::where('status', 'active')->get();

        return view('fixed_assets.edit', compact('fixedAsset', 'farms', 'costCentres'));
    }

    public function update(Request $request, FixedAsset $fixedAsset)
    {
        $data = $request->validate([
            'farm_id'            => 'required|exists:farms,id',
            'cost_centre_id'     => 'nullable|exists:cost_centres,id',
            'asset_code'         => 'required|string|max:50|unique:fixed_assets,asset_code,' . $fixedAsset->id,
            'asset_name'         => 'required|string|max:150',
            'asset_type'         => 'required|string|max:50',
            'purchase_date'      => 'required|date',
            'purchase_cost'      => 'required|numeric|min:0',
            'salvage_value'      => 'nullable|numeric|min:0',
            'useful_life_years'  => 'required|integer|min:1',
            'depreciation_rate'  => 'nullable|numeric|min:0|max:100',
            'description'        => 'nullable|string',
            'status'             => 'required|string|max:30',
        ]);

        $fixedAsset->update($data);

        // Current value recalculate
        $fixedAsset->update(['current_value' => $fixedAsset->calculated_current_value]);

        return redirect()->route('fixed-assets.index')
            ->with('success', 'Fixed Asset updated!');
    }

    public function destroy(FixedAsset $fixedAsset)
    {
        $fixedAsset->delete();
        return redirect()->route('fixed-assets.index')
            ->with('success', 'Fixed Asset deleted!');
    }
}