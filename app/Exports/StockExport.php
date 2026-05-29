<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::with('category')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'SKU',
            'Nama Barang',
            'Kategori',
            'Satuan',
            'Stok',
            'Min Stok',
            'Lokasi Rak',
        ];
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->sku,
            $product->name,
            $product->category ? $product->category->name : '-',
            $product->unit,
            $product->stock,
            $product->min_stock,
            $product->rack_location,
        ];
    }
}
