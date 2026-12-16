<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Enums\TransactionType;
use App\Services\MonthlyRecapService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private const INDONESIAN_MONTHS = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function __construct()
    {
        //
    }

    public function monthly(Request $request, MonthlyRecapService $recapService)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $months = range(1, 12);
        $years = range(now()->year - 2, now()->year + 1);
        $monthNames = self::INDONESIAN_MONTHS;

        $recap = $recapService->recap($month, $year);

        return view('reports.monthly', compact(
            'recap',
            'month',
            'year',
            'months',
            'years',
            'monthNames'
        ));
    }

    public function export(Request $request, MonthlyRecapService $recapService)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $recap = $recapService->recap($month, $year);

        $filename = 'rekap-stok-'.$year.'-'.str_pad($month, 2, '0', STR_PAD_LEFT).'.csv';

        $csv = chr(0xEF).chr(0xBB).chr(0xBF);

        $csv .= implode(';', [
            __('Kode'),
            __('Nama Barang'),
            __('Satuan'),
            __('Saldo Awal'),
            __('Total Masuk'),
            __('Total Keluar'),
            __('Saldo Akhir'),
        ])."\n";

        foreach ($recap as $row) {
            $csv .= implode(';', [
                $row->code,
                $row->name,
                $row->unit,
                (string) $row->opening_balance,
                (string) $row->total_in,
                (string) $row->total_out,
                (string) $row->closing_balance,
            ])."\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}
