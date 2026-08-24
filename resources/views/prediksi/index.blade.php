@extends('layouts.app')

@section('content')

@php
    $prediksi = session('prediksi_data');
@endphp

{{-- ================= FORM PREDIKSI ================= --}}
@if (!$prediksi)

<div class="row">

    <!-- FORM -->
    <div class="col-lg-8 mb-4">
        @if (session('error'))
            <div class="alert alert-danger shadow-sm">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="bg-primary text-white p-4">
                <h4 class="mb-1 fw-bold">
                    Prediksi Stok Barang
                </h4>
                <p class="mb-0 opacity-75">
                    Hitung prediksi stok menggunakan metode
                    Single Exponential Smoothing (SES)
                </p>
            </div>

            <!-- BODY -->
            <div class="card-body p-4 bg-light">
                <form method="POST" action="/prediksi">
                    @csrf
                    <!-- PILIH NAMA BARANG -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Pilih Stok Barang
                        </label>
                        <select name="stockbarang_id"
                                id="stockbarang_id"
                                class="form-select form-select-lg shadow-sm border-0"
                                required>
                            <option value="">-- Pilih Stok Barang --</option>
                            @foreach($stokbarangs as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->code }}
                                    -
                                    {{ $item->name ?? $item->barang->name }}
                                    (Stok: {{ $item->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <!-- ALPHA -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-3 mb-1">
                            <label for="alpha" class="form-label fw-semibold mb-0">
                                Nilai Alpha
                            </label>
                            <span class="badge bg-warning px-3 py-2 rounded-pill"
                                id="alpha-value">
                                α = 0.3
                            </span>
                        </div>
                        <input type="range"
                            class="form-range"
                            name="alpha"
                            id="alpha"
                            min="0.1"
                            max="1.0"
                            step="0.1"
                            value="0.3"
                            required>
                    </div>
                    <!-- PERIODE -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Periode Peramalan
                        </label>
                        <select name="periods"
                                id="periods"
                                class="form-select form-select-lg shadow-sm border-0"
                                required>
                            <option value=""></option>
                            <option value="3">3 Bulan</option>
                            <option value="6">6 Bulan</option>
                        </select>
                    </div>

                    <!-- BUTTON -->
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3 shadow-sm fw-semibold">
                            Hitung Prediksi SES
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- CARA KERJA SES -->
    <div class="col-lg-4">
        <div class="card border-0 shadow rounded-4">
            <div class="bg-primary text-white p-3">
                <h5 class="mb-1 fw-bold">
                    Cara Kerja SES
                </h5>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-1">
                    Rumus Single Exponential Smoothing:
                </p>
                <div class="bg-light rounded-3 p-3 mb-3 text-center">
                    <strong>
                        F<sub>t+1</sub> =
                        α × A<sub>t</sub> +
                        (1 - α) × F<sub>t</sub>
                    </strong>
                </div>
                <ul class="small ps-3">
                    <li>α kecil → prediksi lebih stabil</li>
                    <li>α besar → lebih responsif</li>
                    <li>Total item tersedia: {{ count($stokbarangs) }}</li>
                </ul>
            </div>
        </div>

    </div>

</div>

@endif


<!------------------ HASIL PREDIKSI ---------------------->
@if ($prediksi)

@php
    $data = $prediksi;
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="h3 mb-1 text-gray-800">
            <strong>Hasil Prediksi</strong>
        </h3>
        <div class="small text-muted">
            Barang Diprediksi:
            <strong>
                {{ $data['barang_kode'] }}
                -
                {{ $data['barang_nama'] }}
            </strong>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="/prediksi"
        class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Hitung Ulang
        </a>
        <button onclick="window.print()"
                class="btn btn-danger">
            <i class="fas fa-print"></i>
            Cetak PDF
        </button>
    </div>
    <style>
        @media print {
            .btn,
            .sidebar,
            .navbar,
            nav,
            footer {
                display: none !important;
            }
            body {
                background: #fff !important;
                margin: 0;
                padding: 0;
                color: #000 !important;
            }
            .container-fluid,
            .container {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .card {
                border: 1px solid #ccc !important;
                box-shadow: none !important;
                margin-bottom: 20px !important;
                break-inside: avoid;
            }
            .card-header {
                background: #f5f5f5 !important;
                color: #000 !important;
                border-bottom: 1px solid #ddd !important;
            }
            table {
            width: 100% !important;
            border-collapse: collapse !important;
            }
            table th,
            table td {
                border: 1px solid #000 !important;
                padding: 8px !important;
            }
            thead {
                background: #f1f1f1 !important;
            }
            h1, h2, h3, h4, h5 {
                color: #000 !important;
                margin-bottom: 15px !important;
            }
            * {
                box-shadow: none !important;
            }
            canvas {
                max-width: 100% !important;
                height: auto !important;
            }
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</div>

<!-- CARD INFO -->
<div class="row">
    <!-- STOK -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Stok Saat Ini
                </div>
                <div class="h4 mb-0 font-weight-bold text-gray-800">
                    {{ number_format($data['current_stock']) }}
                </div>
            </div>
        </div>
    </div>
    <!-- FORECAST -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    Prediksi {{ $data['periods'] }} Bulan
                </div>
                <div class="h4 mb-0 font-weight-bold text-gray-800">
                    {{ number_format($data['forecasts'][$data['periods'] - 1] ?? 0) }}
                </div>
            </div>
        </div>
    </div>
    <!-- RESTOCK -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                    Rekomendasi Restock
                </div>
                <div class="h4 mb-0 font-weight-bold {{ $data['rekomendasi'] > 0 ? 'text-danger' : 'text-success' }}">
                    {{ $data['rekomendasi'] > 0 ? number_format($data['rekomendasi']) : 'Cukup' }}
                </div>
            </div>
        </div>
    </div>
</div>


<!-- PARAMETER -->
<div class="card shadow border-0 rounded-4 mb-4">
    <div class="card-body">
        <h6 class="fw-bold mb-2">Parameter Perhitungan</h6>
        <p class="mb-1">
            Alpha (α):
            <strong>{{ $data['alpha'] }}</strong>
        </p>
        <p class="mb-1">
            Periode:
            <strong>{{ $data['periods'] }} bulan</strong>
        </p>
        <p class="mb-0">
            Data historis:
            <strong>{{ count($data['historical_data']) }} bulan</strong>
        </p>
    </div>
</div>

<!-- HISTORIS -->
<div class="card shadow border-0 rounded-4 mb-4">
    <div class="bg-info text-white p-3">
        <h5 class="mb-1 fw-bold">
            Data Historis Stok Barang
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Bulan / Tahun</th>
                        <th class="text-end">Stok Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['historical_data'] as $row)
                        <tr>
                            <td>{{ $row->periode }}</td>
                            <td class="text-end">
                                {{ number_format($row->stok_rata, 0) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SES & GRAFIK -->
<div class="row">
    <!-- TABEL SES -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow border-0 rounded-4 h-100">
            <div class="bg-info text-white p-3">
                <h5 class="mb-1 fw-bold">
                    Perhitungan SES
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>t</th>
                                <th class="text-end">Actual</th>
                                <th class="text-end">Forecast</th>
                                <th class="text-end">Smoothed</th>
                                <th class="text-end">Error</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['ses_calculations'] as $calc)
                                <tr>
                                    <td>{{ $calc['t'] }}</td>
                                    <td class="text-end">{{ number_format($calc['actual'], 2) }}</td>
                                    <td class="text-end">{{ number_format($calc['forecast'], 2) }}</td>
                                    <td class="text-end">{{ number_format($calc['smoothed'], 2) }}</td>
                                    <td class="text-end {{ $calc['error'] > 0 ? 'text-danger' : 'text-success' }}">
                                        {{ number_format($calc['error'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 small text-muted">
                    MSE:
                    <strong>{{ number_format($data['mse'], 2) }}</strong>
                </div>
            </div>
        </div>
    </div>
    <!-- GRAFIK -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow border-0 rounded-4 h-100">
            <div class="bg-info text-white p-3">
                <h5 class="mb-1 fw-bold">
                    Grafik Peramalan
                </h5>
            </div>
            <div class="card-body">
                <canvas id="prediksiChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- DATA CHART --}}
<div id="chart-data"
    data-labels='@json($data["chart_labels"])'
    data-actual='@json($data["historical_stok"])'
    data-forecast='@json($data["chart_forecasts"])'>
</div>
@endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // UPDATE ALPHA VALUE
    const alpha = document.getElementById('alpha');
    if (alpha) {
        alpha.addEventListener('input', function () {
            document.getElementById('alpha-value').textContent = this.value;
        });
    }
    // CHART
    const el = document.getElementById('chart-data');
    const canvas = document.getElementById('prediksiChart');
    if (!el || !canvas) return;
    const labels = JSON.parse(el.dataset.labels || '[]');
    const actual = JSON.parse(el.dataset.actual || '[]');
    const forecast = JSON.parse(el.dataset.forecast || '[]');
    new Chart(canvas, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Data Aktual',
                    data: actual,
                    borderWidth: 2,
                    tension: 0.3
                },
                {
                    label: 'Forecast SES',
                    data: forecast,
                    borderWidth: 2,
                    borderDash: [5, 5],
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endsection