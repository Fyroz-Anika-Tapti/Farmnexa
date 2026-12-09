<?php

namespace App\Http\Controllers;

use App\Models\ShedLeaseAgreement;
use App\Models\ShedLeaseAnimal;
use App\Models\ShedLeaseSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShedLeaseSaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, ShedLeaseAnimal $animal)
    {
        $data = $request->validate([
            'sale_date'   => 'required|date',
            'sale_amount' => 'required|numeric|min:0.01',
            'notes'       => 'nullable|string',
        ]);

        $agreement = $animal->agreement;

        if ($animal->status === 'sold') {
            return back()->withErrors(['error' => 'Animal already sold.']);
        }

        // Actual expense
        $actualExpense = $animal->expenses()->sum('amount');
        $percentage = $agreement->percentage_rate;

        // Calculations
        $calc = ShedLeaseSale::calculate($data['sale_amount'], $percentage, $actualExpense);

        try {
            DB::transaction(function () use ($data, $animal, $agreement, $actualExpense, $percentage, $calc) {
                // Sale record
                ShedLeaseSale::create([
                    'agreement_id'    => $agreement->id,
                    'lease_animal_id' => $animal->id,
                    'sale_date'       => $data['sale_date'],
                    'sale_amount'     => $data['sale_amount'],
                    'percentage_rate' => $percentage,
                    'actual_expense'  => $actualExpense,
                    'profit_share'    => $calc['profit_share'],
                    'fixed_cost_paid' => $calc['fixed_cost_paid'],
                    'owner_share'     => $calc['owner_share'],
                    'paid_to_owner'   => 0,
                    'status'          => 'pending',
                    'notes'           => $data['notes'] ?? null,
                ]);

                // Update animal
                $animal->update([
                    'sale_price' => $data['sale_amount'],
                    'sale_date'  => $data['sale_date'],
                    'status'     => 'sold',
                ]);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }

        return redirect()->route('shed-leases.show', $agreement->id)
            ->with('success', 'Sale recorded! My share: ' . number_format($calc['profit_share'] + $calc['fixed_cost_paid'], 2) . ' BDT');
    }

    public function payOwner(Request $request, ShedLeaseSale $sale)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $remaining = $sale->owner_share - $sale->paid_to_owner;

        if ($data['amount'] > $remaining) {
            return back()->withErrors(['amount' => "Amount exceeds remaining ({$remaining})"]);
        }

        $newPaid = $sale->paid_to_owner + $data['amount'];
        $status = $newPaid >= $sale->owner_share ? 'paid' : 'partial';

        $sale->update([
            'paid_to_owner' => $newPaid,
            'status'        => $status,
        ]);

        return redirect()->route('shed-leases.show', $sale->agreement_id)
            ->with('success', 'Paid to owner: ' . number_format($data['amount'], 2) . ' BDT');
    }
}