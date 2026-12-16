<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Barang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <div>
                    <a href="{{ route('items.create') }}"
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition-colors">
                        {{ __('Tambah Barang') }}
                    </a>
                </div>
                <div class="hidden sm:flex sm:ml-6">
                    <form method="GET" action="{{ route('items.index') }}" class="flex items-center gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="{{ __('Cari kode atau nama barang...') }}"
                               class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 transition-colors duration-200 sm:col-span-2">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-gray-700 border border-transparent rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-gray-600 transition-colors">
                            {{ __('Cari') }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow sm:rounded-lg border border-gray-200">
                <div class="px-4 py-5 sm:px-6">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Daftar Barang') }}</h3>

                        <div class="flex items-center gap-2 sm:shrink-0">
                            <span class="text-sm text-gray-500">{{ __('Tampilkan status:') }}</span>
                            <form method="GET" class="flex gap-1">
                                <input type="hidden" name="search" value="{{ request('search') }}">
                                <button type="submit" name="status" value="all"
                                        class="{{ request('status') !== 'low_stock' && request('status') !== 'out_of_stock' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-300' }} text-xs px-2 py-1 rounded hover:bg-gray-100">
                                    {{ __('Semua') }}
                                </button>
                                <button type="submit" name="status" value="low_stock"
                                        class="{{ request('status') === 'low_stock' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-300' }} text-xs px-2 py-1 rounded hover:bg-gray-100">
                                    {{ __('Stok Menipis') }}
                                </button>
                                <button type="submit" name="status" value="out_of_stock"
                                        class="{{ request('status') === 'out_of_stock' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-300' }} text-xs px-2 py-1 rounded hover:bg-gray-100">
                                    {{ __('Stok Habis') }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Kode') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Nama Barang') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Satuan') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Stok Saat Ini') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Stok Minimum') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($items as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->code }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->unit }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $item->current_stock }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $item->min_stock }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right">
                                            @if ($item->current_stock == 0)
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-full rounded-full bg-red-100 text-red-800">
                                                    {{ __('Habis') }}
                                                </span>
                                            @elseif ($item->current_stock <= $item->min_stock)
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-full rounded-full bg-orange-100 text-orange-800">
                                                    {{ __('Menipis') }}
                                                </span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold leading-full rounded-full bg-green-100 text-green-800">
                                                    {{ __('Aman') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('items.show', $item) }}"
                                               class="text-blue-600 hover:text-blue-900 underline">{{ __('Lihat Kartu Stok') }}</a>
                                            <a href="{{ route('items.edit', $item) }}"
                                               class="ml-4 text-blue-600 hover:text-blue-900 underline">{{ __('Edit') }}</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                            {{ __('Belum ada data barang.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $items->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
