<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Barang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow sm:rounded-lg border border-gray-200">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-6">{{ __('Form Tambah Barang') }}</h3>

                    <form method="POST" action="{{ route('items.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">

                            <div class="sm:col-span-2">
                                <x-input-label for="code" value="{{ __('Kode Barang') }}" />
                                <x-text-input id="code" class="block w-full" type="text" name="code"
                                    value="{{ old('code') }}" required autofocus />
                                <x-input-error :messages="$errors->get('code')" class="mt-2" />
                                <p class="mt-1 text-xs text-gray-500">{{ __('Kode akan diubah huruf besar secara otomatis dan dikunci jika barang sudah memiliki transaksi.') }}</p>
                            </div>

                            <div class="sm:col-span-2">
                                <x-input-label for="name" value="{{ __('Nama Barang') }}" />
                                <x-text-input id="name" class="block w-full" type="text" name="name"
                                    value="{{ old('name') }}" required />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="unit" value="{{ __('Satuan') }}" />
                                <x-text-input id="unit" class="block w-full" type="text" name="unit"
                                    value="{{ old('unit', 'pcs') }}" required />
                                <x-input-error :messages="$errors->get('unit')" class="mt-2" />
                                <p class="mt-1 text-xs text-gray-500">{{ __('Contoh: pcs, pak, rim, dus, lusin, roll') }}</p>
                            </div>

                            <div>
                                <x-input-label for="min_stock" value="{{ __('Stok Minimum') }}" />
                                <x-text-input id="min_stock" class="block w-full" type="number" name="min_stock"
                                    value="{{ old('min_stock', 0) }}" min="0" required />
                                <x-input-error :messages="$errors->get('min_stock')" class="mt-2" />
                                <p class="mt-1 text-xs text-gray-500">{{ __('Barang baru selalu dimulai dari stok 0 dan diisi via transaksi Barang Masuk.') }}</p>
                            </div>

                        </div>

                        <div class="mt-6 sm:mt-8">
                            <x-primary-button>
                                {{ __('Simpan Barang') }}
                            </x-primary-button>
                            <a href="{{ route('items.index') }}"
                               class="ml-3 text-sm text-gray-600 hover:text-gray-900">{{ __('Kembali ke Daftar Barang') }}</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
