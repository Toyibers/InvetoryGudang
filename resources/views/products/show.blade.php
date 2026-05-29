<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-900 dark:hover:text-white transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                Detail Barang
            </h2>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Card -->
        <div class="lg:col-span-1 glass-card rounded-2xl p-6 h-fit">
            <div class="w-16 h-16 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mb-6">
                <i data-lucide="package" class="w-8 h-8"></i>
            </div>
            
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ $product->name }}</h3>
            <p class="text-sm font-mono text-gray-500 bg-gray-100 dark:bg-zinc-800 px-2 py-1 rounded w-fit mb-6">{{ $product->sku }}</p>

            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500">Kategori</p>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $product->category->name ?? '-' }}</p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 dark:bg-zinc-800/50 p-3 rounded-xl border border-gray-100 dark:border-zinc-700">
                        <p class="text-xs text-gray-500 mb-1">Stok Saat Ini</p>
                        <p class="text-xl font-bold {{ $product->stock <= $product->min_stock ? 'text-rose-600' : 'text-emerald-600' }}">
                            {{ $product->stock }} <span class="text-sm font-normal text-gray-500">{{ $product->unit }}</span>
                        </p>
                    </div>
                    <div class="bg-gray-50 dark:bg-zinc-800/50 p-3 rounded-xl border border-gray-100 dark:border-zinc-700">
                        <p class="text-xs text-gray-500 mb-1">Min Stok</p>
                        <p class="text-xl font-bold text-gray-700 dark:text-gray-300">
                            {{ $product->min_stock }} <span class="text-sm font-normal text-gray-500">{{ $product->unit }}</span>
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Lokasi Rak</p>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $product->rack_location ?: '-' }}</p>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 dark:border-zinc-800">
                <a href="{{ route('products.edit', $product) }}" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 dark:bg-zinc-800 dark:border-zinc-700 dark:hover:bg-zinc-700 transition-colors font-medium text-sm text-gray-700 dark:text-gray-300">
                    <i data-lucide="edit-2" class="w-4 h-4"></i> Edit Data
                </a>
            </div>
        </div>

        <!-- History -->
        <div class="lg:col-span-2 glass-card rounded-2xl p-6">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6 border-b border-gray-100 dark:border-zinc-800 pb-4">Riwayat Transaksi</h3>
            
            @php
                $history = collect();
                foreach($product->stockIns as $in) {
                    $history->push((object)[
                        'type' => 'in',
                        'quantity' => $in->quantity,
                        'date' => $in->transaction_date,
                        'notes' => $in->notes,
                        'created_at' => $in->created_at,
                    ]);
                }
                foreach($product->stockOuts as $out) {
                    $history->push((object)[
                        'type' => 'out',
                        'quantity' => $out->quantity,
                        'date' => $out->transaction_date,
                        'notes' => $out->notes,
                        'created_at' => $out->created_at,
                    ]);
                }
                $history = $history->sortByDesc('created_at');
            @endphp

            @if($history->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-gray-500">
                    <i data-lucide="history" class="w-12 h-12 mb-3 opacity-30"></i>
                    <p>Belum ada riwayat transaksi untuk barang ini.</p>
                </div>
            @else
                <div class="relative border-l border-gray-200 dark:border-zinc-700 ml-3 space-y-6">
                    @foreach($history as $item)
                        <div class="mb-6 ml-6 relative">
                            <span class="absolute flex items-center justify-center w-8 h-8 rounded-full -left-10 ring-4 ring-white dark:ring-zinc-900 {{ $item->type == 'in' ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/50' : 'bg-rose-100 text-rose-600 dark:bg-rose-900/50' }}">
                                <i data-lucide="{{ $item->type == 'in' ? 'arrow-down' : 'arrow-up' }}" class="w-4 h-4"></i>
                            </span>
                            <div class="p-4 bg-gray-50 dark:bg-zinc-800/50 rounded-xl border border-gray-100 dark:border-zinc-700/50">
                                <div class="flex justify-between items-start mb-1">
                                    <h4 class="font-bold text-gray-900 dark:text-white">
                                        {{ $item->type == 'in' ? 'Barang Masuk' : 'Barang Keluar' }}
                                    </h4>
                                    <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') }}</span>
                                </div>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="font-bold text-lg {{ $item->type == 'in' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $item->type == 'in' ? '+' : '-' }}{{ $item->quantity }}
                                    </span>
                                    <span class="text-sm text-gray-500">{{ $product->unit }}</span>
                                </div>
                                @if($item->notes)
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 bg-white dark:bg-zinc-900 p-2 rounded border border-gray-200 dark:border-zinc-800">{{ $item->notes }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
