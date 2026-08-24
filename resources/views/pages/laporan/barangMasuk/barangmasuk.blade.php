@extends('layouts.app')

@section('content')
<div class="container">

    <!-- JUDUL -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><strong>Laporan Barang Masuk</strong></h1>
    </div>

    <!-- CARD -->
    <div class="card shadow mb-4">
        <div class="card-body">

            <!-- FILTER -->
            <form method="GET" action="{{ url('/barangMasuk') }}">
                <div class="row mb-3">
                    <div class="col-md-5">
                        <label>Bulan</label>
                        <select name="month" class="form-control" required>
                            <option disabled selected>Pilih Bulan</option>
                            @foreach ([
                                '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
                                '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
                                '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
                            ] as $num => $name)
                                <option value="{{ $num }}" {{ request('month') == $num ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label>Tahun</label>
                        <select name="year" class="form-control" required>
                            <option disabled selected>Pilih Tahun</option>
                            @for ($year = 2020; $year <= date('Y'); $year++)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100">Cari</button>
                    </div>
                </div>
            </form>

            @if(request('month') && request('year'))

                <!-- EXPORT -->
                <div class="mb-3">
                    <a href="{{ url('/barangMasuk/pdf') }}?month={{ request('month') }}&year={{ request('year') }}" 
                        class="btn btn-danger">
                        Export PDF
                    </a>
                    <a href="{{ url('/barangMasuk/excel') }}?month={{ request('month') }}&year={{ request('year') }}" 
                        class="btn btn-success">
                        Export Excel
                    </a>
                </div>

                <!-- SUMMARY -->
                @php
                    $totalStok = $barangs->sum('stock');
                @endphp

                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card border-left-primary shadow">
                            <div class="card-body">
                                <h6>Total Barang Masuk</h6>
                                <h4>{{ $totalStok }}</h4>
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
                                <th>Qty Masuk</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($barangs as $i => $barang)
                            <tr>
                                <td class="text-center">
                                    {{ ($barangs->currentPage() -1) * $barangs->perPage() + $i + 1 }}
                                </td>
                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($barang->created_at)->format('d/m/Y') }}
                                </td>
                                <td>{{ $barang->name }}</td>
                                <td class="text-center">{{ $barang->code }}</td>
                                <td class="text-center">{{ $barang->stock }}</td>
                                <td class="text-center">{{ $barang->category->name ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Tidak ada data barang masuk
                                </td>
                            </tr>
                            @endforelse
                        </tbody>

                        <!-- TOTAL -->
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="4" class="text-end">TOTAL</td>
                                <td class="text-center">{{ $totalStok }}</td>
                                <td></td>
                            </tr>
                        </tfoot>

                    </table>
                </div>

                <!-- PAGINATION -->
                {{ $barangs->appends(request()->query())->links('pagination::bootstrap-5') }}

            @else
                <div class="text-center py-5 text-muted">
                    Pilih bulan & tahun terlebih dahulu
                </div>
            @endif

        </div>
    </div>
</div>
@endsection