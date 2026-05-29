<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('stock-outs.index') }}" class="text-gray-500 hover:text-gray-900 dark:hover:text-white transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Catat Barang Keluar') }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto glass-card rounded-2xl p-6 md:p-8">
        <div class="mb-6 p-4 bg-amber-50 text-amber-800 rounded-xl flex items-start gap-3 border border-amber-100 dark:bg-amber-900/30 dark:border-amber-800/50 dark:text-amber-300">
            <i data-lucide="alert-circle" class="w-5 h-5 shrink-0 mt-0.5"></i>
            <p class="text-sm">Mencatat barang keluar akan memotong stok barang. Pastikan jumlah keluar tidak melebihi stok yang tersedia.</p>
        </div>

        <form action="{{ route('stock-outs.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label for="transaction_date" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Keluar <span class="text-rose-500">*</span></label>
                    <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rose-500 focus:border-rose-500 block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:text-white transition-colors" required>
                    @error('transaction_date')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="product_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih Barang <span class="text-rose-500">*</span></label>
                    <select id="product_id" name="product_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rose-500 focus:border-rose-500 block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:text-white transition-colors" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} ({{ $product->sku }}) - Stok Tersedia: {{ $product->stock }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="quantity" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah Keluar <span class="text-rose-500">*</span></label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rose-500 focus:border-rose-500 block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:text-white transition-colors" required>
                    @error('quantity')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="notes" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Catatan / Keterangan / Tujuan</label>
                    <textarea id="notes" name="notes" rows="3" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-rose-500 focus:border-rose-500 block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:text-white transition-colors" placeholder="Misal: Dikirim ke cabang B">{{ old('notes') }}</textarea>
                    @error('notes')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>
            </div>
            
            <div class="flex justify-end gap-3 pt-6 mt-6 border-t border-gray-100 dark:border-zinc-800">
                <a href="{{ route('stock-outs.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 dark:bg-zinc-800 dark:text-gray-300 dark:border-zinc-700 transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-rose-600 rounded-xl hover:bg-rose-700 transition-colors shadow-sm flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
