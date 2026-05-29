<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Riwayat Barang Masuk') }}
            </h2>
            <a href="{{ route('stock-ins.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-2 text-sm font-medium">
                <i data-lucide="arrow-down-to-line" class="w-4 h-4"></i> Catat Barang Masuk
            </a>
        </div>
    </x-slot>

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50/50 dark:bg-zinc-800/50 dark:text-gray-400 border-b border-gray-100 dark:border-zinc-800">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-medium">Tanggal</th>
                        <th scope="col" class="px-6 py-4 font-medium">Barang</th>
                        <th scope="col" class="px-6 py-4 font-medium">Jumlah</th>
                        <th scope="col" class="px-6 py-4 font-medium">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-zinc-800/80">
                    @forelse($stockIns as $in)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($in->transaction_date)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $in->product->name ?? 'Barang Terhapus' }}</div>
                                <div class="text-xs text-gray-500 font-mono">{{ $in->product->sku ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 rounded">
                                    +{{ $in->quantity }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 text-sm max-w-xs truncate">
                                {{ $in->notes ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i data-lucide="clipboard-list" class="w-12 h-12 mb-3 opacity-30"></i>
                                    <p>Belum ada transaksi barang masuk.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($stockIns->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 dark:border-zinc-800">
                {{ $stockIns->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
