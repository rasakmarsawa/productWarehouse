@extends('layouts.app')

@section('content_header_title', '<h1>' . $item->name . '</h1>')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('items.index') }}">{{ __('Data Barang') }}</a></li>
    <li class="breadcrumb-item active">{{ $item->name }}</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <!-- Profile Image -->
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile text-center">
                        <h3 class="profile-username text-center">{{ $item->name }}</h3>
                        <p class="text-muted text-center">{{ __('Detail Barang') }} · {{ $item->code }} · {{ $item->unit }}</p>

                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b>{{ __('Kode') }}</b> <a class="pull-right">{{ $item->code }}</a>
                            </li>
                            <li class="list-group-item">
                                <b>{{ __('Satuan') }}</b> <a class="pull-right">{{ $item->unit }}</a>
                            </li>
                            <li class="list-group-item">
                                <b>{{ __('Stok Saat Ini') }}</b> <a class="pull-right">
                                    <span class="{{ $item->current_stock <= $item->min_stock ? 'text-danger' : 'text-success' }}">{{ $item->current_stock }} {{ $item->unit }}</span>
                                </a>
                            </li>
                            <li class="list-group-item">
                                <b>{{ __('Stok Minimum') }}</b> <a class="pull-right">{{ $item->min_stock }} {{ $item->unit }}</a>
                            </li>
                        </ul>

                        <a href="{{ route('transactions.in', ['item_id' => $item->id]) }}" class="btn btn-success btn-block"><b>{{ __('Catat Masuk') }}</b></a>
                        <a href="{{ route('transactions.out', ['item_id' => $item->id]) }}" class="btn btn-danger btn-block"><b>{{ __('Catat Keluar') }}</b></a>
                        <a href="{{ route('transactions.correction', ['item_id' => $item->id]) }}" class="btn btn-primary btn-block"><b>{{ __('Buat Koreksi') }}</b></a>
                        <a href="{{ route('items.index') }}" class="btn btn-default btn-block"><b>{{ __('Kembali ke Daftar Barang') }}</b></a>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->

            <div class="col-md-9">
                <div class="card card-primary">
                    <div class="card-header with-border">
                        <h3 class="card-title">{{ __('Kartu Stok') }}</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped" id="stockCardTable">
                            <thead>
                                <tr>
                                    <th>{{ __('Tanggal Transaksi') }}</th>
                                    <th>{{ __('Waktu Input') }}</th>
                                    <th>{{ __('Jenis Mutasi') }}</th>
                                    <th class="text-right">{{ __('Masuk') }}</th>
                                    <th class="text-right">{{ __('Keluar') }}</th>
                                    <th class="text-right">{{ __('Saldo Berjalan') }}</th>
                                    <th>{{ __('Supplier/Tujuan') }}</th>
                                    <th>{{ __('Keterangan') }}</th>
                                    <th>{{ __('Dicatat Oleh') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $runningBalance = 0; @endphp
                                @forelse ($cards as $card)
                                    @php
                                        $tx = $card['transaction'];
                                        $isIncoming = $tx->isIncoming();
                                        $runningBalance += $isIncoming ? (int) $tx->quantity : -(int) $tx->quantity;
                                    @endphp
                                    <tr>
                                        <td>{{ $tx->transaction_date->format('d M Y') }}</td>
                                        <td>{{ $tx->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            <span class="badge {{ $tx->badgeColor() }}">{{ $tx->label() }}</span>
                                        </td>
                                        <td class="text-right">{{ $isIncoming ? $tx->quantity : '-' }}</td>
                                        <td class="text-right">{{ $isIncoming ? '-' : $tx->quantity }}</td>
                                        <td class="text-right">{{ $runningBalance }}</td>
                                        <td>{{ $tx->party_name ?? '-' }}</td>
                                        <td>{{ $tx->notes ?? '-' }}</td>
                                        <td>{{ optional($tx->user)->name }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">{{ __('Belum ada riwayat mutasi stok.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>

    @push('scripts')
    <script>
        $(function () {
            $('#stockCardTable').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "order": [[0, 'desc']],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.8/i18n/Indonesian.json"
                }
            });
        });
    </script>
    @endpush
@endsection
