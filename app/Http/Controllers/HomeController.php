<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use App\Models\Animal;
use App\Models\User;
use App\Models\PoultryBatch;
use App\Models\PoultrySale;
use App\Models\EggProduction;
use App\Models\EggSale;
use App\Models\MilkProduction;
use App\Models\InventoryItem;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // ============ KPIs ============
        $todayMilk = MilkProduction::where('production_date', today())->sum('saleable_liters');
        $todayEggs = EggProduction::where('production_date', today())->sum('saleable_eggs');
        $activeBirds = PoultryBatch::where('status', 'active')->sum('opening_birds');

        $poultrySalesToday = PoultrySale::where('sale_date', today())->sum('total_amount');
        $eggSalesToday     = EggSale::where('sale_date', today())->sum('total_amount');
        $todaySales = $poultrySalesToday + $eggSalesToday;

        // ============ Recent Sales ============
        $recentPoultrySales = PoultrySale::with('batch')->latest('sale_date')->take(5)->get();
        $recentEggSales     = EggSale::latest('sale_date')->take(5)->get();

        // ============ Low Stock ============
        $lowStockItems = InventoryItem::where('status', 'active')
            ->whereColumn('current_stock', '<=', 'reorder_level')
            ->where('reorder_level', '>', 0)
            ->take(5)
            ->get();

        // ============ View ============
        return view('layouts.welcome', [
            'totalFarms'         => Farm::count(),
            'totalAnimals'       => Animal::where('status', 'active')->count(),
            'totalBatches'       => PoultryBatch::where('status', 'active')->count(),
            'totalUsers'         => User::count(),
            'milkToday'          => $todayMilk,
            'eggsToday'          => $todayEggs,
            'birdsActive'        => $activeBirds,
            'salesToday'         => $todaySales,
            'poultrySalesToday'  => $poultrySalesToday,
            'eggSalesToday'      => $eggSalesToday,
            'recentPoultrySales' => $recentPoultrySales,
            'recentEggSales'     => $recentEggSales,
            'lowStockItems'      => $lowStockItems,
        ]);
    }
}