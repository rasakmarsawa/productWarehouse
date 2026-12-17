@extends('layouts.app')

@section('content_header_title', '<h1>' . __('Tambah Barang') . '</h1>')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('items.index') }}">{{ __('Data Barang') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Tambah Barang') }}</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header with-border">
                        <h3 class="card-title">{{ __('Form Tambah Barang') }}</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('items.store') }}">
                            @csrf

                            <div class="form-group">
                                <label>{{ __('Kode Barang') }}</label>
                                <input type="text" name="code" value="{{ old('code') }}"
                                       class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}"
                                       placeholder="{{ __('Contoh: ATK-001') }}" required autofocus>
                                <p class="help-block">{{ __('Kode akan diubah huruf besar secara otomatis dan dikunci jika barang sudah memiliki transaksi.') }}</p>
                                @if ($errors->has('code'))
                                    <span class="invalid-feedback">{{ $errors->first('code') }}</span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label>{{ __('Nama Barang') }}</label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                       class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" required>
                                @if ($errors->has('name'))
                                    <span class="invalid-feedback">{{ $errors->first('name') }}</span>
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Satuan') }}</label>
                                        <input type="text" name="unit" value="{{ old('unit', 'pcs') }}"
                                               class="form-control {{ $errors->has('unit') ? 'is-invalid' : '' }}" required>
                                        <p class="help-block">{{ __('Contoh: pcs, pak, rim, dus, lusin, roll') }}</p>
                                        @if ($errors->has('unit'))
                                            <span class="invalid-feedback">{{ $errors->first('unit') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Stok Minimum') }}</label>
                                        <input type="number" name="min_stock" value="{{ old('min_stock', 0) }}" min="0"
                                               class="form-control {{ $errors->has('min_stock') ? 'is-invalid' : '' }}" required>
                                        <p class="help-block">{{ __('Barang baru selalu dimulai dari stok 0 dan diisi via transaksi Barang Masuk.') }}</p>
                                        @if ($errors->has('min_stock'))
                                            <span class="invalid-feedback">{{ $errors->first('min_stock') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <a href="{{ route('items.index') }}" class="btn btn-default">{{ __('Kembali ke Daftar Barang') }}</a>
                                <button type="submit" class="btn btn-primary float-right">{{ __('Simpan Barang') }}</button>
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
