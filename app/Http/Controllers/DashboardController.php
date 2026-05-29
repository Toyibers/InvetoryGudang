<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = \App\Models\Product::count();
        $totalStock = \App\Models\Product::sum('stock');
        $lowStockProducts = \App\Models\Product::whereColumn('stock', '<=', 'min_stock')->get();
        $recentTransactions = collect(); // We can merge stock ins and outs later or use a union query.
        
        $recentStockIns = \App\Models\StockIn::with('product')->latest()->take(5)->get();
        $recentStockOuts = \App\Models\StockOut::with('product')->latest()->take(5)->get();

        return view('dashboard', compact('totalProducts', 'totalStock', 'lowStockProducts', 'recentStockIns', 'recentStockOuts'));
    }
}
