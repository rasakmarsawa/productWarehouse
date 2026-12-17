@extends('layouts.app')

@section('content_header_title', '<h1>' . __('Buat Transaksi Koreksi') . '</h1>')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('items.index') }}">{{ __('Data Barang') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Buat Transaksi Koreksi') }}</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header with-border">
                        <h3 class="card-title">{{ __('Form Transaksi Koreksi') }}</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->has('stock'))
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <h4><i class="icon fa fa-ban"></i> {{ __('Gagal Mencatat Transaksi') }}</h4>
                                {{ $errors->first('stock') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('transactions.correction.store') }}" x-data="correctionForm()">
                            @csrf

                            <input type="hidden" name="idempotency_key" :value="idempotencyKey">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Barang') }}</label>
                                        <select id="item_id" name="item_id"
                                                x-model="selectedItemId"
                                                @change="loadItemStock"
                                                class="form-control {{ $errors->has('item_id') ? 'is-invalid' : '' }}"
                                                required>
                                            <option value="">{{ __('-- Pilih Barang --') }}</option>
                                            @foreach ($items as $item)
                                                <option value="{{ $item->id }}" {{
                                                    old('item_id', $preselected ?? null) == $item->id ? ' selected' : ''
                                                }}
                                                data-stock="{{ $item->current_stock }}"
                                                data-unit="{{ $item->unit }}">
                                                    {{ $item->code }} - {{ $item->name }} ({{ $item->unit }}) · Stok: {{ $item->current_stock }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('item_id'))
                                            <span class="invalid-feedback">{{ $errors->first('item_id') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Jenis Koreksi') }}</label>
                                        <select id="correction_type" name="correction_type"
                                                x-model="correctionType"
                                                class="form-control {{ $errors->has('correction_type') ? 'is-invalid' : '' }}"
                                                required>
                                            <option value="CORRECTION_IN">{{ __('Koreksi Masuk (tambah stok)') }}</option>
                                            <option value="CORRECTION_OUT">{{ __('Koreksi Keluar (kurang stok)') }}</option>
                                        </select>
                                        @if ($errors->has('correction_type'))
                                            <span class="invalid-feedback">{{ $errors->first('correction_type') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Tanggal Transaksi') }}</label>
                                        <input type="date" name="transaction_date"
                                               value="{{ old('transaction_date', today()->format('Y-m-d')) }}" max="{{ today()->format('Y-m-d') }}"
                                               class="form-control {{ $errors->has('transaction_date') ? 'is-invalid' : '' }}"
                                               required />
                                        @if ($errors->has('transaction_date'))
                                            <span class="invalid-feedback">{{ $errors->first('transaction_date') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6" x-show="selectedItemId" x-cloak>
                                    <div class="form-group">
                                        <label>{{ __('Kuantitas Koreksi') }}</label>
                                        <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1"
                                               class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}"
                                               required />
                                        @if ($errors->has('quantity'))
                                            <span class="invalid-feedback">{{ $errors->first('quantity') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('Alasan Koreksi') }}</label>
                                        <textarea name="notes" rows="3"
                                                  class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}"
                                                  required>{{ old('notes') }}</textarea>
                                        @if ($errors->has('notes'))
                                            <span class="invalid-feedback">{{ $errors->first('notes') }}</span>
                                        @endif
                                        <p class="help-block">{{ __('Jelaskan alasan koreksi (minimal 5 karakter).') }}</p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Sisa Stok Saat Ini') }}</label>
                                        <div class="mt-1">
                                            <p class="text-lg font-medium text-gray-900" x-text="itemStockText">{{ __('Memuat...') }}</p>
                                            <p class="text-xs text-gray-500">{{ __('Stok yang tersedia sebelum koreksi ini dicatat.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <a href="{{ route('items.index') }}" class="btn btn-default">{{ __('Kembali ke Daftar Barang') }}</a>
                                <button type="submit"
                                        x-text="submitText"
                                        :disabled="isSubmitting"
                                        class="btn btn-primary btn-flat disabled:opacity-70 disabled:cursor-not-allowed">
                                    {{ __('Simpan Koreksi') }}
                                </button>
                                <p class="help-block">{{ __('Tombol akan dinonaktifkan saat menyimpan untuk mencegah input ganda.') }}</p>
                            </div>
                        </form>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>

    <script>
        function correctionForm() {
            return {
                idempotencyKey: '{{ \Illuminate\Support\Str::uuid() }}',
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
@endsection
