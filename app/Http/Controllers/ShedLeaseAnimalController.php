<?php

namespace App\Http\Controllers;

use App\Models\ShedLeaseAgreement;
use App\Models\ShedLeaseAnimal;
use Illuminate\Http\Request;

class ShedLeaseAnimalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, ShedLeaseAgreement $shedLease)
    {
        $data = $request->validate([
            'animal_code'     => 'required|string|max:60',
            'animal_type'     => 'required|string|max:50',
            'estimated_value' => 'required|numeric|min:0',
            'notes'           => 'nullable|string',
        ]);

        $data['agreement_id'] = $shedLease->id;
        $data['status'] = 'active';

        ShedLeaseAnimal::create($data);

        // Update total_animals
        $shedLease->update(['total_animals' => $shedLease->animals()->count()]);

        return redirect()->route('shed-leases.show', $shedLease)
            ->with('success', 'Animal added!');
    }

    public function destroy(ShedLeaseAnimal $animal)
    {
        $agreementId = $animal->agreement_id;

        if ($animal->status === 'sold') {
            return back()->withErrors(['error' => 'Cannot delete sold animal.']);
        }

        $animal->delete();

        $agreement = ShedLeaseAgreement::find($agreementId);
        if ($agreement) {
            $agreement->update(['total_animals' => $agreement->animals()->count()]);
        }

        return redirect()->route('shed-leases.show', $agreementId)
            ->with('success', 'Animal deleted!');
    }
}