<?php

namespace App\Http\Controllers;

use App\Models\PoultryPrice;
use Illuminate\Http\Request;

class PoultryPriceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $selectedDate = $request->get('date', today()->format('Y-m-d'));

        // Get prices for selected date
        $prices = PoultryPrice::where('price_date', $selectedDate)
            ->get()
            ->keyBy('bird_type');

        // History — recent prices grouped by date
        $history = PoultryPrice::orderBy('price_date', 'desc')
            ->orderBy('bird_type', 'asc')
            ->paginate(50);

        return view('poultry_prices.index', compact('prices', 'selectedDate', 'history'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'price_date' => 'required|date',
            'prices'     => 'required|array',
            'prices.*.bird_type'       => 'required|string|max:60',
            'prices.*.price_per_kg'    => 'nullable|numeric|min:0',
            'prices.*.price_per_piece' => 'nullable|numeric|min:0',
        ]);

        foreach ($data['prices'] as $p) {
            PoultryPrice::updateOrCreate(
                [
                    'bird_type'  => $p['bird_type'],
                    'price_date' => $data['price_date'],
                ],
                [
                    'price_per_kg'    => $p['price_per_kg'] ?? 0,
                    'price_per_piece' => $p['price_per_piece'] ?? 0,
                ]
            );
        }

        return redirect()->route('poultry-prices.index', ['date' => $data['price_date']])
            ->with('success', 'Prices saved for ' . \Carbon\Carbon::parse($data['price_date'])->format('d M, Y'));
    }

    public function destroy(PoultryPrice $poultryPrice)
    {
        $date = $poultryPrice->price_date->format('Y-m-d');
        $poultryPrice->delete();
        return redirect()->route('poultry-prices.index', ['date' => $date])
            ->with('success', 'Price deleted!');
    }
}