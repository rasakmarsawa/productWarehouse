@extends('layouts.app')

@section('title', __('Data Barang') . ' - ' . config('app.name'))

@section('content_header_title', __('Daftar Barang'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Data Barang') }}</li>
@endsection

@section('content')
    <div class="card card-outline card-primary mt-3">
        <div class="card-header with-border">
            <h3 class="card-title">{{ __('Filter & Pencarian') }}</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('items.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>{{ __('Cari') }}</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   class="form-control" placeholder="{{ __('Cari kode atau nama barang...') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>{{ __('Status') }}</label>
                            <select name="status" class="form-control select2">
                                <option value="" {{ request('status') === null ? 'selected' : '' }}>{{ __('Semua Status') }}</option>
                                <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>{{ __('Stok Menipis') }}</option>
                                <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>{{ __('Stok Habis') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block">{{ __('Cari') }}</button>
                        <a href="{{ route('items.index') }}" class="btn btn-default btn-block mt-3 mt-md-0">{{ __('Reset') }}</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-outline card-primary mt-3">
        <div class="card-header with-border">
            <h3 class="card-title">{{ __('Daftar Barang') }}</h3>
            <div class="card-tools pull-right">
                <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus"></i> {{ __('Tambah Barang') }}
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
                        <th class="text-end">{{ __('Stok Saat Ini') }}</th>
                        <th class="text-end">{{ __('Stok Minimum') }}</th>
                        <th class="text-end">{{ __('Status') }}</th>
                        <th class="text-end">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->code }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->unit }}</td>
                            <td class="text-end">{{ $item->current_stock }}</td>
                            <td class="text-end">{{ $item->min_stock }}</td>
                            <td class="text-end">
                                @if ($item->current_stock == 0)
                                    <span class="badge bg-danger">{{ __('Habis') }}</span>
                                @elseif ($item->current_stock <= $item->min_stock)
                                    <span class="badge bg-warning">{{ __('Menipis') }}</span>
                                @else
                                    <span class="badge bg-success">{{ __('Aman') }}</span>
                                @endif
                            </td>
                            <td class="text-end">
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
@endsection

@push('scripts')
<script>
    $(function () {
            $('#itemsTable').DataTable({
                "paging": true,
                "pageLength": 25,
                "lengthChange": false,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.8/i18n/Indonesian.json"
                }
            });
        $('.select2').select2({
            theme: 'bootstrap5',
            language: {
                noResults: function () {
                    return "Tidak ada data yang ditemukan";
                }
            }
        });
    });
</script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush
