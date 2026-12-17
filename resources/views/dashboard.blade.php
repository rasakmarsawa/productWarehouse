@extends('layouts.app')

@section('content_header_title', '<h1>' . __('Dashboard Operasional') . '<small>' . __('Ringkasan stok dan aktivitas mutasi terbaru.') . '</small></h1>')

@section('content')
    <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="fa fa-box"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ __('Total Jenis Barang') }}</span>
                        <span class="info-box-number">{{ $totalItems }}</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box">
                    <span class="info-box-icon bg-blue"><i class="fa fa-shopping-cart"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ __('Total Transaksi Hari Ini') }}</span>
                        <span class="info-box-number">{{ $totalTransactionsToday }}</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box {{ $lowStockCount > 0 ? 'bg-red' : 'bg-green' }}">
                    <span class="info-box-icon {{ $lowStockCount > 0 ? 'bg-red' : 'bg-green' }}"><i class="fa fa-exclamation-triangle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ __('Jumlah Barang Stok Menipis') }}</span>
                        <span class="info-box-number">{{ $lowStockCount }}</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->

        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header with-border">
                        <h3 class="card-title">
                            <i class="fa fa-exclamation-triangle"></i>
                            {{ __('Peringatan Stok Minimum') }}
                        </h3>
                        <div class="card-tools pull-right">
                            <button type="button" class="btn btn-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <p class="text-muted text-center">{{ __('Barang di mana saldo saat ini kurang dari atau sama dengan stok minimum.') }}</p>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Kode') }}</th>
                                    <th>{{ __('Nama Barang') }}</th>
                                    <th>{{ __('Satuan') }}</th>
                                    <th class="text-right">{{ __('Saldo Saat Ini') }}</th>
                                    <th class="text-right">{{ __('Stok Minimum') }}</th>
                                    <th class="text-right">{{ __('Selisih') }}</th>
                                    <th class="text-right">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lowStockItems as $item)
                                    <tr>
                                        <td>{{ $item->code }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->unit }}</td>
                                        <td class="text-right">{{ $item->current_stock }}</td>
                                        <td class="text-right">{{ $item->min_stock }}</td>
                                        <td class="text-right text-red">
                                            <strong>-{{ $item->min_stock - $item->current_stock }}</strong>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('transactions.in', ['item_id' => $item->id]) }}" class="btn btn-primary btn-xs">{{ __('Catat Masuk') }}</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">{{ __('Tidak ada barang dengan stok menipis.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header with-border">
                        <h3 class="card-title">
                            <i class="fa fa-history"></i>
                            {{ __('Aktivitas Mutasi Terbaru') }}
                        </h3>
                        <div class="card-tools pull-right">
                            <button type="button" class="btn btn-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <p class="text-muted text-center">{{ __('10 transaksi mutasi terbaru dengan nama petugas pencatat.') }}</p>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('Waktu Input') }}</th>
                                    <th>{{ __('Tanggal Transaksi') }}</th>
                                    <th>{{ __('Jenis Mutasi') }}</th>
                                    <th class="text-right">{{ __('Jumlah') }}</th>
                                    <th>{{ __('Dicatat Oleh') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentActivity as $tx)
                                    <tr>
                                        <td>{{ $tx->created_at->format('d M Y H:i') }}</td>
                                        <td>{{ $tx->transaction_date->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge {{ $tx->badgeColor() }}">{{ $tx->label() }}</span>
                                        </td>
                                        <td class="text-right">
                                            <strong>{{ $tx->isIncoming() ? '+' : '-' }}{{ $tx->quantity }} {{ $tx->item->unit }}</strong>
                                        </td>
                                        <td>{{ optional($tx->user)->name }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">{{ __('Belum ada aktivitas mutasi.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
@endsection
