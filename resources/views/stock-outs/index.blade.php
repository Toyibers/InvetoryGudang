<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Riwayat Barang Keluar') }}
            </h2>
            <a href="{{ route('stock-outs.create') }}" class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors shadow-sm flex items-center gap-2 text-sm font-medium">
                <i data-lucide="arrow-up-from-line" class="w-4 h-4"></i> Catat Barang Keluar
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
                    @forelse($stockOuts as $out)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($out->transaction_date)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $out->product->name ?? 'Barang Terhapus' }}</div>
                                <div class="text-xs text-gray-500 font-mono">{{ $out->product->sku ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-rose-600 bg-rose-50 dark:bg-rose-900/30 px-2 py-1 rounded">
                                    -{{ $out->quantity }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 text-sm max-w-xs truncate">
                                {{ $out->notes ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i data-lucide="clipboard-x" class="w-12 h-12 mb-3 opacity-30"></i>
                                    <p>Belum ada transaksi barang keluar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($stockOuts->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 dark:border-zinc-800">
                {{ $stockOuts->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
