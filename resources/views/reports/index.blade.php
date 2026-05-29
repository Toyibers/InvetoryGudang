<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i data-lucide="file-bar-chart" class="w-6 h-6 text-primary"></i>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Laporan') }}
            </h2>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Laporan Stok -->
        <div class="glass-card rounded-2xl p-6 md:p-8 flex flex-col items-center text-center">
            <div class="w-20 h-20 rounded-full bg-red-50 text-red-500 dark:bg-red-900/30 dark:text-red-400 flex items-center justify-center mb-6 border-4 border-white dark:border-zinc-800 shadow-sm">
                <i data-lucide="file-text" class="w-10 h-10"></i>
            </div>
            
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Laporan PDF</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-8">
                Cetak laporan lengkap seluruh stok barang yang ada di gudang ke dalam format dokumen PDF yang rapi dan siap cetak.
            </p>
            
            <a href="{{ route('reports.pdf') }}" target="_blank" class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl transition-colors shadow-sm font-medium">
                <i data-lucide="printer" class="w-5 h-5"></i> Cetak PDF
            </a>
        </div>

        <div class="glass-card rounded-2xl p-6 md:p-8 flex flex-col items-center text-center">
            <div class="w-20 h-20 rounded-full bg-emerald-50 text-emerald-500 dark:bg-emerald-900/30 dark:text-emerald-400 flex items-center justify-center mb-6 border-4 border-white dark:border-zinc-800 shadow-sm">
                <i data-lucide="file-spreadsheet" class="w-10 h-10"></i>
            </div>
            
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Export Excel</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-8">
                Unduh seluruh data barang dan stok saat ini dalam format spreadsheet Excel untuk diolah lebih lanjut.
            </p>
            
            <a href="{{ route('reports.excel') }}" class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl transition-colors shadow-sm font-medium">
                <i data-lucide="download" class="w-5 h-5"></i> Export Excel
            </a>
        </div>
    </div>
</x-app-layout>
