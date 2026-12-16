<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-baseline">
            <div>
                <a href="{{ route('items.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-900 transition-colors">{{ __('Data Barang') }}</a>
                <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">{{ __('Catat Barang Keluar') }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ __('Transaksi tipe OUT mengurangi saldo stok barang.') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-2xl">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">{{ __('Form Barang Keluar') }}</h3>

            <form method="POST" action="{{ route('transactions.out.store') }}" x-data="transactionForm()">
                @csrf

                <input type="hidden" name="idempotency_key" :value="idempotencyKey">

                <div class="grid grid-cols-1 gap-6 gap-x-4 sm:grid-cols-2 lg:grid-cols-3">

                    <div class="sm:col-span-2 lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Barang') }}</label>
                        <select id="item_id" name="item_id"
                                x-model="selectedItemId"
                                @change="loadItemStock"
                                class="w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md leading-5 bg-white transition-colors duration-200 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                required>
                            <option value="">{{ __('-- Pilih Barang --') }}</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}"{{
                                    old('item_id', $preselected ?? null) == $item->id ? ' selected' : ''
                                }}
                                data-stock="{{ $item->current_stock }}"
                                data-unit="{{ $item->unit }}">
                                    {{ $item->code }} - {{ $item->name }} ({{ $item->unit }}) · Stok: {{ $item->current_stock }}
                                </option>
                            @endforeach
                        </select>
                        @error('item_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Tanggal Transaksi') }}</label>
                        <input type="date" name="transaction_date"
                               value="{{ old('transaction_date', today()->format('Y-m-d')) }}" max="{{ today()->format('Y-m-d') }}"
                               class="w-full pl-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               required />
                        @error('transaction_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div x-show="selectedItemId" x-cloak>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Kuantitas Keluar') }}</label>
                        <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1"
                               class="w-full pl-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               required />
                        @error('quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2 lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Tujuan') }}</label>
                        <input type="text" name="party_name" value="{{ old('party_name') }}"
                               placeholder="{{ __('Contoh: CV Sinar Abadi') }}"
                               class="w-full pl-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               required />
                        @error('party_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2 lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Keterangan') }}</label>
                        <input type="text" name="notes" value="{{ old('notes') }}"
                               placeholder="{{ __('Opsional') }}"
                               class="w-full pl-3 py-2 border border-gray-300 rounded-md leading-5 bg-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                        @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2 lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Sisa Stok Saat Ini') }}</label>
                        <div class="mt-1">
                            <p class="text-lg font-medium text-gray-900" x-text="itemStockText">{{ __('Memuat...') }}</p>
                            <p class="text-xs text-gray-500">{{ __('Stok yang tersedia sebelum transaksi ini dicatat.') }}</p>
                        </div>
                    </div>

                </div>

                <div class="mt-8 flex justify-end">
                    <a href="{{ route('items.index') }}"
                       class="mr-3 text-sm text-gray-600 hover:text-gray-900 transition-colors">{{ __('Kembali ke Daftar Barang') }}</a>
                    <button type="submit"
                            x-text="submitText"
                            :disabled="isSubmitting"
                            class="inline-flex items-center gap-2 px-6 py-2.5 text-base font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-600 transition-colors disabled:opacity-70 disabled:cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        {{ __('Simpan Transaksi') }}
                    </button>
                    <p class="ml-4 text-xs text-gray-500 mt-1 hidden sm:block">{{ __('Tombol akan dinonaktifkan saat menyimpan untuk mencegah input ganda.') }}</p>
                </div>
            </form>
        </div>

        <!-- 5 Transaksi Terakhir widget -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-full">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 013 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    {{ __('5 Transaksi Terakhir') }}
                </h3>
            </div>
            <div class="space-y-3" x-data="{ lastTransactions: [] }" x-init="loadLastTransactions()">
                <template x-for="tx in lastTransactions" :key="tx.id">
                    <div class="flex items-center gap-3 border-b border-gray-50 pb-2 last:border-0 px-4 py-2">
                        <span class="text-xs text-gray-500 w-20" x-text="tx.date"></span>
                        <span class="inline-flex px-2 py-0.5 text-[10px] font-semibold leading-full rounded-full"
                              :class="tx.isIncoming ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                              x-text="tx.label"></span>
                        <span class="text-xs text-gray-900 w-10 text-right" x-text="tx.qty"></span>
                        <span class="text-xs text-gray-600 truncate" x-text="tx.party"></span>
                    </div>
                </template>
                <div x-show="lastTransactions.length === 0" class="px-4 py-6 text-center text-xs text-gray-500">
                    {{ __('Belum ada transaksi terbaru.') }}
                </div>
            </div>
        </div>
    </div>

    <script>
        function transactionForm() {
            return {
                idempotencyKey: '{{ \Illuminate\Support\Str::uuid() }}',
                selectedItemId: '',
                itemStock: 0,
                itemUnit: '{{ __('unit') }}',
                isSubmitting: false,
                init() {
                    this.selectedItemId = '{{ old('item_id', $preselected ?? '') }}';
                    if (this.selectedItemId) this.loadItemStock();
                },
                loadItemStock() {
                    const el = document.getElementById('item_id');
                    const opt = el.options[el.selectedIndex];
                    if (opt) {
                        this.itemStock = opt.dataset.stock || 0;
                        this.itemUnit = opt.dataset.unit || '{{ __('unit') }}';
                    }
                },
                get submitText() {
                    return this.isSubmitting ? '{{ __('Menyimpan...') }}' : '{{ __('Simpan Transaksi') }}';
                },
                get itemStockText() {
                    return this.itemStock + ' ' + this.itemUnit;
                }
            };
        }
    </script>
</x-app-layout>
