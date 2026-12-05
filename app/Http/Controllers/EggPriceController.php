<?php

namespace App\Http\Controllers;

use App\Models\EggPrice;
use Illuminate\Http\Request;

class EggPriceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $selectedDate = $request->get('date', today()->format('Y-m-d'));
        $prices = EggPrice::where('price_date', $selectedDate)->get()->keyBy('egg_type');
        $history = EggPrice::orderBy('price_date', 'desc')
            ->orderBy('egg_type', 'asc')
            ->paginate(50);

        return view('egg_prices.index', compact('prices', 'selectedDate', 'history'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'price_date' => 'required|date',
            'prices'     => 'required|array',
            'prices.*.egg_type'       => 'required|string|max:60',
            'prices.*.rate_per_tray'  => 'nullable|numeric|min:0',
            'prices.*.rate_per_dozen' => 'nullable|numeric|min:0',
            'prices.*.rate_per_piece' => 'nullable|numeric|min:0',
        ]);

        foreach ($data['prices'] as $p) {
            EggPrice::updateOrCreate(
                [
                    'egg_type'   => $p['egg_type'],
                    'price_date' => $data['price_date'],
                ],
                [
                    'rate_per_tray'  => $p['rate_per_tray'] ?? 0,
                    'rate_per_dozen' => $p['rate_per_dozen'] ?? 0,
                    'rate_per_piece' => $p['rate_per_piece'] ?? 0,
                ]
            );
        }

        return redirect()->route('egg-prices.index', ['date' => $data['price_date']])
            ->with('success', 'Egg prices saved!');
    }

    public function destroy(EggPrice $eggPrice)
    {
        $date = $eggPrice->price_date->format('Y-m-d');
        $eggPrice->delete();
        return redirect()->route('egg-prices.index', ['date' => $date])
            ->with('success', 'Price deleted!');
    }
}