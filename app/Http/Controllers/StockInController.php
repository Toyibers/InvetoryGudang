<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with('product')->latest()->paginate(10);
        return view('stock-ins.index', compact('stockIns'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('stock-ins.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $stockIn = StockIn::create($validated);
            $product = $stockIn->product;
            $product->increment('stock', $stockIn->quantity);
        });

        return redirect()->route('stock-ins.index')->with('success', 'Barang masuk berhasil dicatat.');
    }

    public function show(StockIn $stockIn)
    {
        $stockIn->load('product');
        return view('stock-ins.show', compact('stockIn'));
    }
}
