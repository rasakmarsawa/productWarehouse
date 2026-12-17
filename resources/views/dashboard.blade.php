@extends('layouts.app')

@section('title', __('Dashboard Operasional') . ' - ' . config('app.name'))

@section('content_header_title', __('Dashboard Operasional'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Dashboard') }}</li>
@endsection

@section('content')
    <div class="row">
        <!-- Info Boxes (KPI Cards) -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $totalItems }}</h3>
                    <p>{{ __('Total Jenis Barang') }}</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-box"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $totalTransactionsToday }}</h3>
                    <p>{{ __('Total Transaksi Hari Ini') }}</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-cart"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-{{ $lowStockCount > 0 ? 'danger' : 'info' }}">
                <div class="inner">
                    <h3>{{ $lowStockCount }}</h3>
                    <p>{{ __('Jumlah Barang Stok Menipis') }}</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary mt-3">
        <div class="card-header with-border">
            <h3 class="card-title">{{ __('Peringatan Stok Minimum') }}</h3>
                </div>
                <div class="card-body p-0">
                    <div class="text-center py-3">
                        <p class="text-muted small">{{ __('Barang di mana saldo saat ini kurang dari atau sama dengan stok minimum.') }}</p>
                    </div>
                    <table class="table table-striped table-bordered" id="lowStockTable">
                        <thead>
                            <tr>
                                <th>{{ __('Kode') }}</th>
                                <th>{{ __('Nama Barang') }}</th>
                                <th class="text-end">{{ __('Saldo Saat Ini') }}</th>
                                <th class="text-end">{{ __('Stok Minimum') }}</th>
                                <th class="text-end">{{ __('Selisih') }}</th>
                                <th class="text-end">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStockItems as $item)
                                <tr>
                                    <td>{{ $item->code }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td class="text-end">{{ $item->current_stock }}</td>
                                    <td class="text-end">{{ $item->min_stock }}</td>
                                    <td class="text-end text-danger">-{{ $item->min_stock - $item->current_stock }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('transactions.in', ['item_id' => $item->id]) }}" class="btn btn-sm btn-primary">{{ __('Catat Masuk') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">{{ __('Tidak ada barang dengan stok menipis.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

    <div class="card card-outline card-primary mt-3">
        <div class="card-header with-border">
            <h3 class="card-title">{{ __('Aktivitas Mutasi Terbaru') }}</h3>
                </div>
                <div class="card-body p-0">
                    <div class="text-center py-3">
                        <p class="text-muted small">{{ __('10 transaksi mutasi terbaru dengan nama petugas pencatat.') }}</p>
                    </div>
                    <table class="table table-striped table-bordered" id="recentActivityTable">
                        <thead>
                            <tr>
                                <th>{{ __('Waktu Input') }}</th>
                                <th>{{ __('Tanggal Transaksi') }}</th>
                                <th>{{ __('Jenis Mutasi') }}</th>
                                <th class="text-end">{{ __('Jumlah') }}</th>
                                <th>{{ __('Dicatat Oleh') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentActivity as $tx)
                                <tr>
                                    <td>{{ $tx->created_at->format('d M Y H:i') }}</td>
                                    <td>{{ $tx->transaction_date->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $tx->isIncoming() ? 'success' : 'danger' }}">{{ $tx->label() }}</span>
                                    </td>
                                    <td class="text-end">
                                        <strong>{{ $tx->isIncoming() ? '+' : '-' }}{{ $tx->quantity }} {{ $tx->item->unit }}</strong>
                                    </td>
                                    <td>{{ optional($tx->user)->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">{{ __('Belum ada aktivitas mutasi.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

    @push('scripts')
    <script>
        $(function () {
            $('#lowStockTable').DataTable({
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
            $('#recentActivityTable').DataTable({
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
        });
    </script>
    @endpush
@endsection
