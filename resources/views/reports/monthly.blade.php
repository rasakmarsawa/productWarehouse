<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-baseline">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Rekap Stok Bulanan') }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ __('Laporan saldo stok per bulan berdasarkan tanggal transaksi.') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('reports.monthly.export', ['month' => $month, 'year' => $year]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 013 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    {{ __('Unduh CSV') }}
                </a>
                <button onclick="window.print()"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition-colors print-only-button">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H5a2 2 0 00-2 2v4h2a2 2 0 002 2zm0 0v2a2 2 0 002 2h6a2 2 0 002-2V9a2 2 0 00-2-2h-2z"></path></svg>
                    {{ __('Cetak Laporan') }}
                </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('reports.monthly') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <label for="month" class="text-sm font-medium text-gray-700">{{ __('Bulan') }}</label>
                    <select id="month" name="month" class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md leading-5 bg-white sm:w-auto sm:max-w-xs transition-colors duration-200">
                        @foreach ($months as $m)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ $monthNames[$m] ?? \Illuminate\Support\Carbon::create()->month($m)->format('F') }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-3">
                    <label for="year" class="text-sm font-medium text-gray-700">{{ __('Tahun') }}</label>
                    <select id="year" name="year" class="border-gray-300 focus:ring-blue-500 focus:border-blue-500 block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md leading-5 bg-white sm:w-auto sm:max-w-xs transition-colors duration-200">
                        @foreach ($years as $y)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition-colors sm:w-auto">
                    {{ __('Tampilkan Laporan') }}
                </button>

                <a href="{{ route('reports.monthly', ['month' => now()->month, 'year' => now()->year]) }}"
                   class="text-sm text-gray-600 hover:text-gray-900 sm:ml-2">{{ __('Bulan ini') }}</a>
            </div>
        </form>

        <!-- Report Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden print-table-container">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <span>{{ __('Rekap Periode ') }}</span>
                    <span class="font-semibold text-blue-600">{{ $monthNames[$month] }} {{ $year }}</span>
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Kode') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Nama Barang') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Satuan') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Saldo Awal') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Total Masuk') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Total Keluar') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider font-bold">{{ __('Saldo Akhir') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($recap as $row)
                            <tr class="hover:bg-gray-50 transition-colors {{ $row->closing_balance <= 0 ? 'bg-red-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $row->code }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $row->unit }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $row->opening_balance }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-green-700 text-right">{{ $row->total_in }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-red-700 text-right">{{ $row->total_out }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">{{ $row->closing_balance }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    <svg class="w-10 h-10 mx-auto text-gray-300 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    <p class="text-sm font-medium text-gray-900 mb-1">{{ __('Tidak ada data barang untuk periode ini.') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .print-only-button, nav, header, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .print-table-container {
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
</x-app-layout>
