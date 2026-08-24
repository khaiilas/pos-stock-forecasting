@extends('layouts.app')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><strong>Dashboard</strong></h1>
</div>

<!-- Cards Row -->
<div class="row">
    <!-- Barang Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Barang
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $stokbarangCount }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Card -->
    <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Kategori
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $categoryCount }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-bars fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stok Menipis Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Stok Menipis
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{-- Menghitung jumlah barang yang stoknya antara 1 hingga 10 --}}
                                {{ $stokbarangs->where('stock', '>', 0)->where('stock', '<=', 10)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    <!-- Stok Habis Card -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Stok Habis
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{-- Menghitung jumlah barang yang stoknya 0 --}}
                                    {{ $stokbarangs->where('stock', '<=', 0)->count() }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>

    <!-- Grafik Penjualan -->
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Grafik Penjualan 
                    </h6>
                    <form method="GET">
                        <select name="filter" onchange="this.form.submit()" class="form-control form-control-sm">
                            <option value="harian" {{ request('filter') == 'harian' ? 'selected' : '' }}>
                                Harian
                            </option>
                            <option value="bulanan" {{ request('filter') == 'bulanan' ? 'selected' : '' }}>
                                Bulanan
                            </option>
                        </select>
                    </form>
                </div>
                <div style="height: 280px;">
                    <canvas id="chartPenjualan"
                        data-labels='@json($labels)'
                        data-qty='@json($dataQty)'
                        data-pendapatan='@json($dataPendapatan)'>
                    </canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const canvas = document.getElementById('chartPenjualan');

        if (canvas) {
            const labels = JSON.parse(canvas.dataset.labels || '[]');
            const qty = JSON.parse(canvas.dataset.qty || '[]');
            const pendapatan = JSON.parse(canvas.dataset.pendapatan || '[]');

            const ctx = canvas.getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Jumlah Penjualan',
                            data: qty,
                            backgroundColor: 'rgba(54, 162, 235, 0.5)'
                        },
                        {
                            type: 'line',
                            label: 'Pendapatan (Rp)',
                            data: pendapatan,
                            borderColor: 'red',
                            borderWidth: 2,
                            fill: false,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        yAxes: [
                            {
                                id: 'y',
                                position: 'left',
                                ticks: { beginAtZero: true }
                            },
                            {
                                id: 'y1',
                                position: 'right',
                                ticks: {
                                    beginAtZero: true,
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                },
                                gridLines: { drawOnChartArea: false }
                            }
                        ]
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, data) {
                                if (tooltipItem.datasetIndex === 1) {
                                    return 'Pendapatan: Rp ' + tooltipItem.yLabel.toLocaleString('id-ID');
                                } else {
                                    return 'Jumlah: ' + tooltipItem.yLabel;
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection