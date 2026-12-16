<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-baseline">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Buat Transaksi Koreksi') }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ __('Gunakan koreksi untuk memperbaiki kesalahan pencatatan stok. Alasan wajib diisi.') }}</p>
            </div>
            <a href="{{ route('items.index') }}"
               class="text-sm text-gray-600 hover:text-gray-900">{{ __('Kembali ke Daftar Barang') }}</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow sm:rounded-lg border border-gray-200">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-6">{{ __('Form Transaksi Koreksi') }}</h3>

                    <form method="POST" action="{{ route('transactions.correction.store') }}" x-data="correctionForm()">
                        @csrf

                        <input type="hidden" name="idempotency_key" :value="idempotencyKey">

                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2 lg:grid-cols-3">

                            <div class="sm:col-span-2 lg:col-span-2">
                                <x-input-label for="item_id" value="{{ __('Barang') }}" />
                                <select id="item_id" name="item_id"
                                        x-model="selectedItemId"
                                        @change="loadItemStock"
                                        class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md leading-5 bg-white transition-colors duration-200 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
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
                                <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
                            </div>

                            <div class="sm:col-span-2 lg:col-span-2">
                                <x-input-label for="correction_type" value="{{ __('Jenis Koreksi') }}" />
                                <select id="correction_type" name="correction_type"
                                        x-model="correctionType"
                                        class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md leading-5 bg-white transition-colors duration-200 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                        required>
                                    <option value="CORRECTION_IN">{{ __('Koreksi Masuk (tambah stok)') }}</option>
                                    <option value="CORRECTION_OUT">{{ __('Koreksi Keluar (kurang stok)') }}</option>
                                </select>
                                <x-input-error :messages="$errors->get('correction_type')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="transaction_date" value="{{ __('Tanggal Transaksi') }}" />
                                <x-text-input id="transaction_date" class="block w-full" type="date" name="transaction_date"
                                    value="{{ old('transaction_date', today()->format('Y-m-d')) }}" max="{{ today()->format('Y-m-d') }}" required />
                                <x-input-error :messages="$errors->get('transaction_date')" class="mt-2" />
                            </div>

                            <div x-show="selectedItemId" x-cloak>
                                <x-input-label for="quantity" value="{{ __('Kuantitas Koreksi') }}" />
                                <x-text-input id="quantity" class="block w-full" type="number" name="quantity"
                                    value="{{ old('quantity', 1) }}" min="1" required />
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            </div>

                            <div class="sm:col-span-2 lg:col-span-2">
                                <x-input-label for="notes" value="{{ __('Alasan Koreksi') }}" />
                                <textarea id="notes" name="notes" rows="3"
                                          class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md leading-5 bg-white transition-colors duration-200 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                          required>{{ old('notes') }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                                <p class="mt-1 text-xs text-gray-500">{{ __('Jelaskan alasan koreksi (minimal 5 karakter).') }}</p>
                            </div>

                            <div class="sm:col-span-2 lg:col-span-2">
                                <x-input-label value="{{ __('Sisa Stok Saat Ini') }}" />
                                <div class="mt-1">
                                    <p class="text-lg font-medium text-gray-900" x-text="itemStockText">{{ __('Memuat...') }}</p>
                                    <p class="text-xs text-gray-500">{{ __('Stok yang tersedia sebelum koreksi ini dicatat.') }}</p>
                                </div>
                            </div>

                        </div>

                        <div class="mt-8 sm:mt-10">
                            <button type="submit"
                                    x-text="submitText"
                                    :disabled="isSubmitting"
                                    class="inline-flex w-full justify-center items-center px-6 py-3 text-base font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition-colors disabled:opacity-70 disabled:cursor-not-allowed">
                                {{ __('Simpan Koreksi') }}
                            </button>
                            <p class="mt-3 text-xs text-gray-500">
                                {{ __('Tombol akan dinonaktifkan saat menyimpan untuk mencegah input ganda.') }}
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 5 Transaksi Terakhir widget -->
            <div class="mt-6 sm:mt-8 lg:mt-0 lg:col-span-1 lg:row-span-2">
                <div class="bg-white overflow-hidden shadow sm:rounded-lg border border-gray-200 h-full">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('5 Transaksi Terakhir') }}</h3>
                        <div class="space-y-3" x-data="{ lastTransactions: [] }" x-init="loadLastTransactions()">
                            <template x-for="tx in lastTransactions" :key="tx.id">
                                <div class="flex items-center gap-3 border-b border-gray-50 pb-2 last:border-0">
                                    <span class="text-xs text-gray-500 w-16" x-text="tx.date"></span>
                                    <span class="inline-flex px-2 py-0.5 text-[10px] font-semibold leading-full rounded-full"
                                          :class="tx.isIncoming ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                          x-text="tx.label"></span>
                                    <span class="text-xs text-gray-900 w-8 text-right" x-text="tx.qty"></span>
                                    <span class="text-xs text-gray-600 truncate" x-text="tx.party"></span>
                                </div>
                            </template>
                            <div x-show="lastTransactions.length === 0" class="text-center py-4 text-xs text-gray-500">
                                {{ __('Belum ada transaksi terbaru.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function correctionForm() {
            return {
                idempotencyKey: '{{ (string) \Illuminate\Support\Str::uuid() }}',
                selectedItemId: '',
                correctionType: 'CORRECTION_IN',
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
                    return this.isSubmitting ? '{{ __('Menyimpan...') }}' : '{{ __('Simpan Koreksi') }}';
                },
                get itemStockText() {
                    return this.itemStock + ' ' + this.itemUnit;
                }
            };
        }
    </script>
</x-app-layout>
