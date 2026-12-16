<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-baseline">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Data Barang') }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ __('Kelola master barang dan pantau saldo stok saat ini.') }}</p>
            </div>
            <a href="{{ route('items.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                {{ __('Tambah Barang') }}
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Search & Filter -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form method="GET" action="{{ route('items.index') }}" class="flex flex-col sm:flex-row gap-4 items-end sm:items-center">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-medium text-gray-500 uppercase mb-1">{{ __('Cari') }}</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="{{ __('Cari kode atau nama barang...') }}"
                           class="w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 transition-colors sm:text-sm">
                </div>

                <div class="flex gap-2 sm:shrink-0">
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-gray-700 border border-transparent rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-gray-600 transition-colors">
                        {{ __('Cari') }}
                    </button>

                    <div class="relative">
                        <button type="button"
                                class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-500 transition-colors">
                            {{ __('Status') }}
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-data="{ open: false }" x-show="open" x-transition class="absolute right-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                            <form method="GET" class="space-y-0">
                                <input type="hidden" name="search" value="{{ request('search') }}">
                                <button type="submit" name="status" value="all"
                                        class="{{ request('status') !== 'low_stock' && request('status') !== 'out_of_stock' ? 'bg-blue-50 text-blue-700' : 'text-gray-700' }} w-full flex items-center gap-3 px-4 py-2 text-sm rounded-none hover:bg-gray-100 transition-colors">
                                    {{ __('Semua') }}
                                </button>
                                <button type="submit" name="status" value="low_stock"
                                        class="{{ request('status') === 'low_stock' ? 'bg-blue-50 text-blue-700' : 'text-gray-700' }} w-full flex items-center gap-3 px-4 py-2 text-sm rounded-none hover:bg-gray-100 transition-colors">
                                    {{ __('Stok Menipis') }}
                                </button>
                                <button type="submit" name="status" value="out_of_stock"
                                        class="{{ request('status') === 'out_of_stock' ? 'bg-blue-50 text-blue-700' : 'text-gray-700' }} w-full flex items-center gap-3 px-4 py-2 text-sm rounded-none hover:bg-gray-100 transition-colors">
                                    {{ __('Stok Habis') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Items Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Kode') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Nama Barang') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Satuan') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Stok Saat Ini') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Stok Minimum') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($items as $item)
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->code }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->unit }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900 font-medium">{{ $item->current_stock }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">{{ $item->min_stock }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                    @if ($item->current_stock == 0)
                                        <span class="inline-flex px-2.5 py-0.5 text-[10px] font-semibold leading-full rounded-full bg-red-100 text-red-800 border border-red-200">
                                            {{ __('Habis') }}
                                        </span>
                                    @elseif ($item->current_stock <= $item->min_stock)
                                        <span class="inline-flex px-2.5 py-0.5 text-[10px] font-semibold leading-full rounded-full bg-orange-100 text-orange-800 border border-orange-200">
                                            {{ __('Menipis') }}
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 text-[10px] font-semibold leading-full rounded-full bg-green-100 text-green-800 border border-green-200">
                                            {{ __('Aman') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('items.show', $item) }}"
                                       class="text-blue-600 hover:text-blue-900 hover:underline transition-colors">{{ __('Lihat Kartu Stok') }}</a>
                                    <a href="{{ route('items.edit', $item) }}"
                                       class="ml-3 text-gray-600 hover:text-gray-900 hover:underline transition-colors">{{ __('Edit') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    <svg class="w-10 h-10 mx-auto text-gray-300 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    <p class="text-sm font-medium text-gray-900 mb-1">{{ __('Belum ada data barang.') }}</p>
                                    <p class="text-xs text-gray-500">{{ __('Mulai menambahkan barang pertama Anda.') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $items->links() }}
        </div>
    </div>
</x-app-layout>
