<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Data Barang') }}
            </h2>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <form action="{{ route('products.index') }}" method="GET" class="flex-1 md:w-64">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-500">
                            <i data-lucide="search" class="w-4 h-4"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" class="bg-white border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full pl-10 p-2 dark:bg-zinc-900 dark:border-zinc-700 dark:placeholder-gray-400 dark:text-white" placeholder="Cari barang atau SKU...">
                    </div>
                </form>
                
                <a href="{{ route('products.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-2 text-sm font-medium whitespace-nowrap">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Filters -->
    <div class="mb-6 flex gap-2 overflow-x-auto pb-2">
        <a href="{{ route('products.index') }}" class="px-4 py-1.5 rounded-full text-sm font-medium whitespace-nowrap transition-colors {{ !request('category_id') ? 'bg-gray-800 text-white dark:bg-gray-200 dark:text-gray-900' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 dark:bg-zinc-900 dark:border-zinc-700 dark:text-gray-400 dark:hover:bg-zinc-800' }}">
            Semua
        </a>
        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="px-4 py-1.5 rounded-full text-sm font-medium whitespace-nowrap transition-colors {{ request('category_id') == $category->id ? 'bg-gray-800 text-white dark:bg-gray-200 dark:text-gray-900' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 dark:bg-zinc-900 dark:border-zinc-700 dark:text-gray-400 dark:hover:bg-zinc-800' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50/50 dark:bg-zinc-800/50 dark:text-gray-400 border-b border-gray-100 dark:border-zinc-800">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-medium">Barang</th>
                        <th scope="col" class="px-6 py-4 font-medium">SKU</th>
                        <th scope="col" class="px-6 py-4 font-medium">Kategori</th>
                        <th scope="col" class="px-6 py-4 font-medium">Stok</th>
                        <th scope="col" class="px-6 py-4 font-medium">Lokasi</th>
                        <th scope="col" class="px-6 py-4 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-zinc-800/80">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $product->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 font-mono text-xs">
                                {{ $product->sku }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-zinc-700 dark:text-gray-300">
                                    {{ $product->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold {{ $product->stock <= $product->min_stock ? 'text-rose-600' : 'text-emerald-600' }}">
                                        {{ $product->stock }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $product->unit }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                                {{ $product->rack_location ?: '-' }}
                            </td>
                            <td class="px-6 py-4 flex items-center justify-end gap-3">
                                <a href="{{ route('products.show', $product) }}" class="text-blue-500 hover:text-blue-600 transition-colors" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('products.edit', $product) }}" class="text-amber-500 hover:text-amber-600 transition-colors" title="Edit">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-600 transition-colors" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i data-lucide="package-open" class="w-12 h-12 mb-3 opacity-30"></i>
                                    <p>Belum ada data barang.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 dark:border-zinc-800">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
