<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-baseline">
            <div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('items.index') }}"
                       class="text-sm text-gray-500 hover:text-gray-900 transition-colors">{{ __('Data Barang') }}</a>
                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ $item->name }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ __('Detail Barang') }} · {{ $item->code }} · {{ $item->unit }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('transactions.in', ['item_id' => $item->id]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    {{ __('Catat Masuk') }}
                </a>
                <a href="{{ route('transactions.out', ['item_id' => $item->id]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    {{ __('Catat Keluar') }}
                </a>
                <a href="{{ route('transactions.correction', ['item_id' => $item->id]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4 4l4-4m4 4V4m0 0l-4 4m-4 4m4 4h4m-4-4V4m0 0l-4 4"></path></svg>
                    {{ __('Buat Koreksi') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Info Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">{{ __('Kode') }}</p>
                    <p class="text-lg font-medium text-gray-900 break-all">{{ $item->code }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">{{ __('Nama Barang') }}</p>
                    <p class="text-lg font-medium text-gray-900 break-all">{{ $item->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">{{ __('Satuan') }}</p>
                    <p class="text-lg font-medium text-gray-900">{{ $item->unit }}</p>
                </div>
                <div class="flex items-end gap-1">
                    <p class="text-3xl font-bold {{ $item->current_stock <= $item->min_stock ? 'text-red-600' : 'text-gray-900' }}">{{ $item->current_stock }}</p>
                    <p class="text-xs font-medium text-gray-500">{{ $item->unit }}</p>
                </div>
            </div>
            <div class="px-6 py-2 border-t border-gray-100 bg-gray-50">
                <p class="text-xs text-gray-500">{{ __('Stok Minimum: ') }}<span class="text-gray-900 font-medium">{{ $item->min_stock }} {{ $item->unit }}</span></p>
            </div>
        </div>

        <!-- Stock Card Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 00-2-2z"></path></svg>
                    {{ __('Kartu Stok') }}
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Tanggal Transaksi') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Waktu Input') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Jenis Mutasi') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Masuk') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Keluar') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Saldo Berjalan') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Supplier/Tujuan') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Keterangan') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Dicatat Oleh') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @php $runningBalance = 0; @endphp
                        @forelse ($cards as $card)
                            @php
                                $tx = $card['transaction'];
                                $isIncoming = $tx->isIncoming();
                                $runningBalance += $isIncoming ? (int) $tx->quantity : -(int) $tx->quantity;
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $tx->transaction_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tx->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="inline-flex px-2.5 py-0.5 text-[10px] font-semibold leading-full rounded-full {{ $tx->badgeColor() }}">
                                        {{ $tx->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                    {{ $isIncoming ? $tx->quantity : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                    {{ $isIncoming ? '-' : $tx->quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-right">{{ $runningBalance }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $tx->party_name ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $tx->notes ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ optional($tx->user)->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                                    <svg class="w-10 h-10 mx-auto text-gray-300 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    <p class="text-sm font-medium text-gray-900 mb-1">{{ __('Belum ada riwayat mutasi stok.') }}</p>
                                    <p class="text-xs text-gray-500">{{ __('Catat transaksi barang masuk untuk memulai.') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
