@extends('layouts.app')

@section('content_header_title', '<h1>' . __('Data Barang') . '</h1>')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Data Barang') }}</li>
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Search & Filter -->
        <div class="card card-primary card-outline">
            <div class="card-header with-border">
                <h3 class="card-title">{{ __('Filter & Pencarian') }}</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('items.index') }}" class="form-horizontal">
                    <div class="form-group row mb-3">
                        <label for="search" class="col-sm-2 col-form-label">{{ __('Cari') }}</label>
                        <div class="col-sm-8">
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                   class="form-control" placeholder="{{ __('Cari kode atau nama barang...') }}">
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" class="btn btn-primary btn-flat">{{ __('Cari') }}</button>
                        </div>
                    </div>
                    <div class="form-group row mb-3">
                        <label for="status" class="col-sm-2 col-form-label">{{ __('Status') }}</label>
                        <div class="col-sm-8">
                            <select name="status" id="status" class="form-control">
                                <option value="" {{ request('status') === null ? 'selected' : '' }}>{{ __('Semua Status') }}</option>
                                <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>{{ __('Stok Menipis') }}</option>
                                <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>{{ __('Stok Habis') }}</option>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <a href="{{ route('items.index') }}" class="btn btn-default btn-flat">{{ __('Reset') }}</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Items Table -->
        <div class="card card-primary card-outline mt-3">
            <div class="card-header with-border">
                <h3 class="card-title">{{ __('Daftar Barang') }}</h3>
                <div class="card-tools pull-right">
                    <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-plus"></i> {{ __('Tambah Barang') }}
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-bordered" id="itemsTable">
                    <thead>
                        <tr>
                            <th>{{ __('Kode') }}</th>
                            <th>{{ __('Nama Barang') }}</th>
                            <th>{{ __('Satuan') }}</th>
                            <th class="text-right">{{ __('Stok Saat Ini') }}</th>
                            <th class="text-right">{{ __('Stok Minimum') }}</th>
                            <th class="text-right">{{ __('Status') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>{{ $item->code }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->unit }}</td>
                                <td class="text-right">{{ $item->current_stock }}</td>
                                <td class="text-right">{{ $item->min_stock }}</td>
                                <td class="text-right">
                                    @if ($item->current_stock == 0)
                                        <span class="badge badge-danger">{{ __('Habis') }}</span>
                                    @elseif ($item->current_stock <= $item->min_stock)
                                        <span class="badge badge-warning">{{ __('Menipis') }}</span>
                                    @else
                                        <span class="badge badge-success">{{ __('Aman') }}</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('items.show', $item) }}" class="btn btn-info btn-sm">{{ __('Lihat Kartu Stok') }}</a>
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-default btn-sm">{{ __('Edit') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">{{ __('Belum ada data barang.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                {{ $items->links() }}
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(function () {
            $('#itemsTable').DataTable({
                "paging": false,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": false,
                "autoWidth": false,
                "responsive": true,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.8/i18n/Indonesian.json"
                }
            });
        });
    </script>
    @endpush
@endsection
