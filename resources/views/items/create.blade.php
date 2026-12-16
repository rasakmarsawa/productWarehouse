<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-baseline">
            <div>
                <a href="{{ route('items.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-900 transition-colors">{{ __('Data Barang') }}</a>
                <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ __('Tambah Barang') }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ __('Transaksi tipe IN menambah saldo stok barang.') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">{{ __('Form Tambah Barang') }}</h3>

            <form method="POST" action="{{ route('items.store') }}">
                @csrf

                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Kode Barang') }}</label>
                        <input type="text" name="code" value="{{ old('code') }}"
                               class="w-full pl-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               required autofocus />
                        <p class="mt-1 text-xs text-gray-500">{{ __('Kode akan diubah huruf besar secara otomatis dan dikunci jika barang sudah memiliki transaksi.') }}</p>
                        @error('code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Nama Barang') }}</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="w-full pl-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               required />
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Satuan') }}</label>
                        <input type="text" name="unit" value="{{ old('unit', 'pcs') }}"
                               class="w-full pl-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               required />
                        <p class="mt-1 text-xs text-gray-500">{{ __('Contoh: pcs, pak, rim, dus, lusin, roll') }}</p>
                        @error('unit') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Stok Minimum') }}</label>
                        <input type="number" name="min_stock" value="{{ old('min_stock', 0) }}" min="0"
                               class="w-full pl-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               required />
                        <p class="mt-1 text-xs text-gray-500">{{ __('Barang baru selalu dimulai dari stok 0 dan diisi via transaksi Barang Masuk.') }}</p>
                        @error('min_stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                </div>

                <div class="mt-8 flex justify-end">
                    <a href="{{ route('items.index') }}"
                       class="mr-3 text-sm text-gray-600 hover:text-gray-900 transition-colors">{{ __('Kembali ke Daftar Barang') }}</a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 text-base font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ __('Simpan Barang') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
