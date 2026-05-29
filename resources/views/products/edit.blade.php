<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-900 dark:hover:text-white transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Barang') }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto glass-card rounded-2xl p-6 md:p-8">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="col-span-2">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Barang <span class="text-rose-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-primary focus:border-primary block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:placeholder-gray-400 dark:text-white transition-colors" required>
                    @error('name')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="sku" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">SKU / Kode Barang <span class="text-rose-500">*</span></label>
                    <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-primary focus:border-primary block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:placeholder-gray-400 dark:text-white transition-colors" required>
                    @error('sku')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="category_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kategori <span class="text-rose-500">*</span></label>
                    <select id="category_id" name="category_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-primary focus:border-primary block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:placeholder-gray-400 dark:text-white transition-colors" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="unit" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Satuan <span class="text-rose-500">*</span></label>
                    <input type="text" id="unit" name="unit" value="{{ old('unit', $product->unit) }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-primary focus:border-primary block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:placeholder-gray-400 dark:text-white transition-colors" required>
                    @error('unit')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="rack_location" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Lokasi Rak</label>
                    <input type="text" id="rack_location" name="rack_location" value="{{ old('rack_location', $product->rack_location) }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-primary focus:border-primary block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:placeholder-gray-400 dark:text-white transition-colors">
                    @error('rack_location')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="stock" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Stok Saat Ini <span class="text-xs font-normal text-gray-500">(Gunakan Transaksi In/Out untuk mengubah stok secara ideal)</span></label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-primary focus:border-primary block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:placeholder-gray-400 dark:text-white transition-colors">
                    @error('stock')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="min_stock" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Batas Stok Minimum</label>
                    <input type="number" id="min_stock" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" min="0" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-primary focus:border-primary block w-full p-3 dark:bg-zinc-800/50 dark:border-zinc-700 dark:placeholder-gray-400 dark:text-white transition-colors">
                    @error('min_stock')<p class="mt-2 text-sm text-rose-500">{{ $message }}</p>@enderror
                </div>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-zinc-800">
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 dark:bg-zinc-800 dark:text-gray-300 dark:border-zinc-700 transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-primary rounded-xl hover:bg-blue-600 transition-colors shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-app-layout>
