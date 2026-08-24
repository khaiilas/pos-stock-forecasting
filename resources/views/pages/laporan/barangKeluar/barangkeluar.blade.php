@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Judul -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><strong>Laporan Transaksi</strong></h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <!-- FILTER -->
            <form method="GET" action="{{ url('/barangKeluar') }}">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Filter</label>
                    <select name="filter" class="form-control" onchange="toggleFilter(this.value)">
                        <option value="" disabled selected>Pilih Filter</option>
                        <option value="harian" {{ request('filter') == 'harian' ? 'selected' : '' }}>
                            Harian
                        </option>
                        <option value="bulanan" {{ request('filter') == 'bulanan' ? 'selected' : '' }}>
                            Bulanan
                        </option>
                    </select>
                </div>
                <!-- HARIAN -->
                <div class="col-md-4" id="filter-harian">
                    <label>Tanggal</label>
                    <input type="date"
                        name="tanggal"
                        class="form-control"
                        value="{{ request('tanggal') }}">
                </div>
                <!-- BULANAN -->
                <div class="col-md-3" id="filter-bulan">
                    <label>Bulan</label>
                    <select name="month" class="form-control">
                        @foreach ([
                            '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
                            '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
                            '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
                        ] as $num => $name)
                            <option value="{{ $num }}"
                                {{ request()->has('month') ? (request('month') == $num ? 'selected' : '') : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3" id="filter-tahun">
                    <label>Tahun</label>
                    <select name="year" class="form-control">
                        @for ($year = 2020; $year <= date('Y'); $year++)
                            <option value="{{ $year }}"
                                {{ request()->has('year') ? (request('year') == $year ? 'selected' : '') : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                        Cari
                    </button>
                </div>
            </div>
        </form>

            @if (
                    (request('filter') == 'harian' && request('tanggal')) ||
                    (request('filter') == 'bulanan' && request('month') && request('year'))
                )

                <!-- Export -->
                <div class="mb-3">
                    <a href="{{ url('/barangKeluar/pdf') }}?filter={{ request('filter') }}&tanggal={{ request('tanggal') }}&month={{ request('month') }}&year={{ request('year') }}"
                    class="btn btn-danger"
                    target="_blank">
                        Export PDF
                    </a>
                    <a href="{{ url('/barangKeluar/excel') }}?filter={{ request('filter') }}&tanggal={{ request('tanggal') }}&month={{ request('month') }}&year={{ request('year') }}"
                    class="btn btn-success"
                    target="_blank">
                        Export Excel
                    </a>
                </div>

                <!-- SUMMARY -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="card border-left-primary shadow">
                            <div class="card-body">
                                <h6>Total Barang Keluar</h6>
                                <h4>{{ $totalQty }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-left-success shadow">
                            <div class="card-body">
                                <h6>Total Pendapatan</h6>
                                <h4>Rp{{ number_format($totalUang,0,',','.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TABEL -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Kode</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($barangkeluars as $i => $item)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
                                </td>
                                <td>{{ $item->stokbarang->barang->name ?? '-' }}</td>
                                <td class="text-center">{{ $item->stokbarang->barang->code ?? '-' }}</td>
                                <td class="text-center">{{ $item->jumlah_keluar }}</td>
                                <td class="text-end">
                                    Rp{{ number_format($item->stokbarang->harga ?? 0,0,',','.') }}
                                </td>
                                <td class="text-end">
                                    Rp{{ number_format(($item->stokbarang->harga ?? 0) * $item->jumlah_keluar,0,',','.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Tidak ada data
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                        <!-- TOTAL FOOTER -->
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="4" class="text-end">Total Keselueuhan</td>
                                <td class="text-center">
                                    {{ $barangkeluars->sum('jumlah_keluar') }}
                                </td>
                                <td></td>
                                <td class="text-end">
                                    Rp{{ number_format(
                                        $barangkeluars->sum(function($item){
                                            return ($item->stokbarang->harga ?? 0) * $item->jumlah_keluar;
                                        }),
                                    0,',','.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Pagination -->
                {{ $barangkeluars->appends(request()->query())->links('pagination::bootstrap-5') }}

            @else
                <div class="text-center py-5 text-muted">
                    Pilih rentang waktu terlebih dahulu
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleFilter(value) {
        if (value == 'harian') {
            $('#filter-harian').show();
            $('#filter-bulan').hide();
            $('#filter-tahun').hide();
        } else {
            $('#filter-harian').hide();
            $('#filter-bulan').show();
            $('#filter-tahun').show();
        }
    }
    toggleFilter("{{ request('filter', 'harian') }}");
</script>
@endsection