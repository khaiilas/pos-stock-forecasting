@extends('layouts.app')

@section('content')

@if (session('success'))
    <script>
        Swal.fire({
            title: "Berhasil!",
            text: "{{ session('success') }}",
            icon: "success"
        })
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            title: "Gagal!",
            text: "{{ session('error') }}",
            icon: "error"
        })
    </script>
@endif

@if (session('message'))
    <div class="alert alert-info">
        {{ session('message') }}
    </div>
@endif

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <strong>Data Barang Keluar</strong>
    </h1>
</div>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h6 class="h6 mb-0 text-gray-800">
            Tanggal: {{ \Carbon\Carbon::today()->translatedFormat('d-F-Y') }}
        </h6>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="card shadow">

            <div class="card-body">

                @php
                    $grandTotal = $barangkeluars->sum('total');
                    $totalQty = $barangkeluars->sum('jumlah_keluar');
                @endphp

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kode</th>
                            <th>Jumlah Keluar</th>
                            <th>Harga</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($barangkeluars as $i => $item)
                        <tr>

                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td class="text-center">{{ $item->kode }}</td>
                            <td class="text-center">{{ $item->jumlah_keluar }}</td>
                            <td class="text-end">Rp{{ number_format($item->harga,0,',','.') }}</td>
                            <td class="text-end">Rp{{ number_format($item->total,0,',','.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Tidak ada data
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">
                                TOTAL
                            </td>

                            <td class="text-center">
                                {{ $totalQty }}
                            </td>

                            <td></td>

                            <td class="text-end">
                                Rp{{ number_format($grandTotal,0,',','.') }}
                            </td>
                        </tr>
                    </tfoot>

                </table>

            </div>

        </div>
    </div>
</div>

@endsection