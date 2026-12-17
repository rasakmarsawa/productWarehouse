@extends('layouts.app')

@section('content_header_title', '<h1>' . __('Edit Barang') . '</h1>')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('items.index') }}">{{ __('Data Barang') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('items.show', $item) }}">{{ __('Detail Barang') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit Barang') }}</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header with-border">
                        <h3 class="card-title">{{ __('Edit Data Barang') }}</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('items.update', $item) }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>{{ __('Kode Barang') }}</label>
                                <input type="text" name="code" value="{{ old('code', $item->code) }}"
                                       {{ $codeLocked ? 'disabled' : '' }}
                                       class="form-control {{ $codeLocked ? 'bg-gray-200' : '' }} {{ $errors->has('code') ? 'is-invalid' : '' }}"
                                       placeholder="{{ __('Contoh: ATK-001') }}" required>
                                @if ($codeLocked)
                                    <p class="help-block text-warning">{{ __('Kode dikunci karena barang ini sudah memiliki riwayat transaksi dan tidak dapat diubah.') }}</p>
                                @endif
                                @if ($errors->has('code'))
                                    <span class="invalid-feedback">{{ $errors->first('code') }}</span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label>{{ __('Nama Barang') }}</label>
                                <input type="text" name="name" value="{{ old('name', $item->name) }}"
                                       class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('name'))
                                    <span class="invalid-feedback">{{ $errors->first('name') }}</span>
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Satuan') }}</label>
                                        <input type="text" name="unit" value="{{ old('unit', $item->unit) }}"
                                               class="form-control {{ $errors->has('unit') ? 'is-invalid' : '' }}" required>
                                        @if ($errors->has('unit'))
                                            <span class="invalid-feedback">{{ $errors->first('unit') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Stok Minimum') }}</label>
                                        <input type="number" name="min_stock" value="{{ old('min_stock', $item->min_stock) }}" min="0"
                                               class="form-control {{ $errors->has('min_stock') ? 'is-invalid' : '' }}" required>
                                        @if ($errors->has('min_stock'))
                                            <span class="invalid-feedback">{{ $errors->first('min_stock') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <a href="{{ route('items.show', $item) }}" class="btn btn-default">{{ __('Kembali ke Detail Barang') }}</a>
                                <button type="submit" class="btn btn-primary float-right">{{ __('Simpan Perubahan') }}</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
@endsection
