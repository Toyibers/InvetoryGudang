<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="glass-card rounded-2xl p-6 flex flex-col items-start gap-4">
            <div class="p-3 bg-blue-100 text-blue-600 rounded-xl dark:bg-blue-900/30 dark:text-blue-400">
                <i data-lucide="package" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Macam Barang</p>
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalProducts }}</h3>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-6 flex flex-col items-start gap-4">
            <div class="p-3 bg-emerald-100 text-emerald-600 rounded-xl dark:bg-emerald-900/30 dark:text-emerald-400">
                <i data-lucide="layers" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Stok Tersedia</p>
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($totalStock, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6 flex flex-col items-start gap-4">
            <div class="p-3 bg-rose-100 text-rose-600 rounded-xl dark:bg-rose-900/30 dark:text-rose-400">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Stok Menipis / Habis</p>
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $lowStockProducts->count() }}</h3>
            </div>
        </div>
        
        <div class="glass-card rounded-2xl p-6 flex flex-col items-start gap-4">
            <div class="p-3 bg-purple-100 text-purple-600 rounded-xl dark:bg-purple-900/30 dark:text-purple-400">
                <i data-lucide="activity" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Transaksi Hari Ini</p>
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">
                    {{ $recentStockIns->where('transaction_date', '>=', now()->startOfDay())->count() + $recentStockOuts->where('transaction_date', '>=', now()->startOfDay())->count() }}
                </h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Stock Out Alerts -->
        <div class="glass-card rounded-2xl p-6 flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="bell" class="w-5 h-5 text-rose-500"></i> Peringatan Stok
                </h3>
                <a href="{{ route('products.index') }}" class="text-sm font-medium text-primary hover:underline">Lihat Semua</a>
            </div>
            
            <div class="flex-1 overflow-y-auto pr-2 space-y-4 max-h-[300px]">
                @forelse($lowStockProducts as $item)
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-zinc-800/50 rounded-xl border border-gray-100 dark:border-zinc-800/80">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 flex items-center justify-center font-bold">
                                {{ substr($item->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $item->name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->sku }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold {{ $item->stock == 0 ? 'text-rose-600' : 'text-amber-600' }}">{{ $item->stock }}</p>
                            <p class="text-xs text-gray-500">Min: {{ $item->min_stock }}</p>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center h-full text-gray-500 py-8">
                        <i data-lucide="check-circle-2" class="w-12 h-12 text-emerald-400 mb-3 opacity-50"></i>
                        <p>Semua stok barang aman.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="glass-card rounded-2xl p-6 flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="history" class="w-5 h-5 text-primary"></i> Aktivitas Terakhir
                </h3>
            </div>
            
            <div class="flex-1 overflow-y-auto pr-2 space-y-4 max-h-[300px]">
                @php
                    $activities = collect();
                    foreach($recentStockIns as $in) {
                        $activities->push((object)[
                            'type' => 'in',
                            'product' => $in->product->name,
                            'quantity' => $in->quantity,
                            'date' => $in->created_at,
                        ]);
                    }
                    foreach($recentStockOuts as $out) {
                        $activities->push((object)[
                            'type' => 'out',
                            'product' => $out->product->name,
                            'quantity' => $out->quantity,
                            'date' => $out->created_at,
                        ]);
                    }
                    $activities = $activities->sortByDesc('date')->take(5);
                @endphp

                @forelse($activities as $activity)
                    <div class="flex items-center gap-4">
                        <div class="relative flex items-center justify-center w-10 h-10 rounded-full {{ $activity->type == 'in' ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-rose-100 text-rose-600 dark:bg-rose-900/30 dark:text-rose-400' }}">
                            <i data-lucide="{{ $activity->type == 'in' ? 'arrow-down-to-line' : 'arrow-up-from-line' }}" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $activity->type == 'in' ? 'Barang Masuk' : 'Barang Keluar' }}
                            </p>
                            <p class="text-sm text-gray-500 truncate">
                                <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $activity->product }}</span>
                                - {{ $activity->quantity }} unit
                            </p>
                        </div>
                        <div class="text-xs text-gray-400 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($activity->date)->diffForHumans() }}
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center h-full text-gray-500 py-8">
                        <i data-lucide="wind" class="w-12 h-12 mb-3 opacity-30"></i>
                        <p>Belum ada aktivitas transaksi.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
