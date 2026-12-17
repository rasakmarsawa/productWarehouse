@extends('layouts.app')

@section('content_header_title', '<h1>' . __('Rekap Stok Bulanan') . '<small>' . __('Laporan saldo stok per bulan berdasarkan tanggal transaksi.') . '</small></h1>')

@section('content')
    <div class="container-fluid">
        <!-- Filter Form -->
        <div class="card card-primary card-outline">
            <div class="card-header with-border">
                <h3 class="card-title">{{ __('Filter Laporan') }}</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.monthly') }}" class="form-horizontal">
                    <div class="form-group row mb-3">
                        <label for="month" class="col-sm-2 col-form-label">{{ __('Bulan') }}</label>
                        <div class="col-sm-4">
                            <select id="month" name="month" class="form-control select2">
                                @foreach ($months as $m)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ $monthNames[$m] ?? \Illuminate\Support\Carbon::create()->month($m)->format('F') }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-3">
                        <label for="year" class="col-sm-2 col-form-label">{{ __('Tahun') }}</label>
                        <div class="col-sm-4">
                            <select id="year" name="year" class="form-control select2">
                                @foreach ($years as $y)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" class="btn btn-primary btn-flat btn-block">{{ __('Tampilkan Laporan') }}</button>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-offset-2 col-sm-4">
                            <a href="{{ route('reports.monthly', ['month' => now()->month, 'year' => now()->year]) }}" class="btn btn-default btn-flat btn-block">{{ __('Bulan ini') }}</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Export buttons -->
        <div class="row mt-3">
            <div class="col-md-6 col-xs-12">
                <a href="{{ route('reports.monthly.export', ['month' => $month, 'year' => $year]) }}"
                   class="btn btn-success btn-block btn-flat">
                    <i class="fa fa-file-excel"></i> {{ __('Unduh CSV') }}
                </a>
            </div>
            <div class="col-md-6 col-xs-12">
                <button onclick="window.print()" class="btn btn-primary btn-block btn-flat print-only-button">
                    <i class="fa fa-print"></i> {{ __('Cetak Laporan') }}
                </button>
            </div>
        </div>

        <!-- Report Table -->
        <div class="card card-primary card-outline mt-3 print-table-container">
            <div class="card-header with-border">
                <h3 class="card-title">{{ __('Rekap Periode ') }} <span class="text-blue">{{ $monthNames[$month] }} {{ $year }}</span></h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-striped" id="recapTable">
                    <thead>
                        <tr>
                            <th>{{ __('Kode') }}</th>
                            <th>{{ __('Nama Barang') }}</th>
                            <th>{{ __('Satuan') }}</th>
                            <th class="text-right">{{ __('Saldo Awal') }}</th>
                            <th class="text-right">{{ __('Total Masuk') }}</th>
                            <th class="text-right">{{ __('Total Keluar') }}</th>
                            <th class="text-right">{{ __('Saldo Akhir') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recap as $row)
                            <tr {{ $row->closing_balance <= 0 ? 'class="bg-red-50"' : '' }}>
                                <td>{{ $row->code }}</td>
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->unit }}</td>
                                <td class="text-right">{{ $row->opening_balance }}</td>
                                <td class="text-right text-green">{{ $row->total_in }}</td>
                                <td class="text-right text-red">{{ $row->total_out }}</td>
                                <td class="text-right"><strong>{{ $row->closing_balance }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">{{ __('Tidak ada data barang untuk periode ini.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>

    @push('scripts')
    <script>
        $(function () {
            $('#recapTable').DataTable({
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

    <style>
        @media print {
            .print-only-button, .main-header, .main-sidebar, .control-sidebar, .main-footer, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .print-table-container {
                box-shadow: none !important;
                border: none !important;
            }
            .content-wrapper, .content {
                margin-left: 0 !important;
            }
        }
    </style>
@endsection
