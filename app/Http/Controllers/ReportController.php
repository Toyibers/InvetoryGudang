<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\StockExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function exportPdf(Request $request)
    {
        $products = Product::with('category')->get();
        $pdf = Pdf::loadView('reports.pdf', compact('products'));
        return $pdf->download('laporan-stok-barang.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new StockExport, 'laporan-stok-barang.xlsx');
    }
}
