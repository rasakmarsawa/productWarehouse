@extends('layouts.app')

@section('title', __('Rekap Stok Bulanan') . ' - ' . config('app.name'))

@section('content_header_title', __('Rekap Stok Bulanan'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Rekap Bulanan') }}</li>
@endsection

@section('content')
    <!-- Filter Form Card -->
    <div class="card card-outline card-primary mt-3">
        <div class="card-header with-border">
            <h3 class="card-title">{{ __('Filter Laporan') }}</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.monthly') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>{{ __('Bulan') }}</label>
                            <select id="month" name="month" class="form-control select2">
                                @foreach ($months as $m)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ $monthNames[$m] ?? \Illuminate\Support\Carbon::create()->month($m)->format('F') }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>{{ __('Tahun') }}</label>
                            <select id="year" name="year" class="form-control select2">
                                @foreach ($years as $y)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block">{{ __('Tampilkan Laporan') }}</button>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <a href="{{ route('reports.monthly', ['month' => now()->month, 'year' => now()->year]) }}" class="btn btn-default btn-block mt-3 mt-md-0">{{ __('Bulan ini') }}</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="row mt-3">
        <div class="col-md-6 col-xs-12">
            <a href="{{ route('reports.monthly.export', ['month' => $month, 'year' => $year]) }}"
               class="btn btn-success btn-block btn-flat">
                <i class="bi bi-file-excel"></i> {{ __('Unduh CSV') }}
            </a>
        </div>
        <div class="col-md-6 col-xs-12">
            <button onclick="window.print()" class="btn btn-primary btn-block btn-flat print-only-button">
                <i class="bi bi-print"></i> {{ __('Cetak Laporan') }}
            </button>
        </div>
    </div>

    <!-- Report Table -->
    <div class="card card-outline card-primary mt-3 print-table-container">
        <div class="card-header with-border">
            <h3 class="card-title">{{ __('Rekap Periode ') }} <span class="text-primary">{{ $monthNames[$month] }} {{ $year }}</span></h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped" id="recapTable">
                <thead>
                    <tr>
                        <th>{{ __('Kode') }}</th>
                        <th>{{ __('Nama Barang') }}</th>
                        <th>{{ __('Satuan') }}</th>
                        <th class="text-end">{{ __('Saldo Awal') }}</th>
                        <th class="text-end">{{ __('Total Masuk') }}</th>
                        <th class="text-end">{{ __('Total Keluar') }}</th>
                        <th class="text-end">{{ __('Saldo Akhir') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recap as $row)
                        <tr {{ $row->closing_balance <= 0 ? 'class="bg-danger-subtle"' : '' }}>
                            <td>{{ $row->code }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->unit }}</td>
                            <td class="text-end">{{ $row->opening_balance }}</td>
                            <td class="text-end text-success">{{ $row->total_in }}</td>
                            <td class="text-end text-danger">{{ $row->total_out }}</td>
                            <td class="text-end"><strong>{{ $row->closing_balance }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">{{ __('Tidak ada data barang untuk periode ini.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
            $('#recapTable').DataTable({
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

<style>
    @media print {
        .print-only-button, .app-header, .app-sidebar, .app-footer, .no-print {
            display: none !important;
        }
        body {
            background: white !important;
        }
        .print-table-container {
            box-shadow: none !important;
            border: none !important;
        }
        .app-wrapper, .app-main, .app-content {
            margin-left: 0 !important;
        }
    }
</style>
