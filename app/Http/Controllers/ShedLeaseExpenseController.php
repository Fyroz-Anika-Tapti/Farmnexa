<?php

namespace App\Http\Controllers;

use App\Models\ShedLeaseAnimal;
use App\Models\ShedLeaseExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShedLeaseExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, ShedLeaseAnimal $animal)
    {
        $data = $request->validate([
            'expense_date' => 'required|date',
            'expense_type' => 'required|string|max:50',
            'amount'       => 'required|numeric|min:0.01',
            'description'  => 'nullable|string',
        ]);

        $data['lease_animal_id'] = $animal->id;
        $data['recorded_by']     = Auth::id();

        ShedLeaseExpense::create($data);

        return redirect()->route('shed-leases.show', $animal->agreement_id)
            ->with('success', 'Expense added: ' . number_format($data['amount'], 2) . ' BDT');
    }

    public function destroy(ShedLeaseExpense $expense)
    {
        $agreementId = $expense->animal->agreement_id;
        $expense->delete();

        return redirect()->route('shed-leases.show', $agreementId)
            ->with('success', 'Expense deleted!');
    }
}