<!-- @extends('layouts.app')

@section('content')
<div class=\"d-sm-flex align-items-center justify-content-between mb-4\">
    <a href=\"/prediksi\" class=\"btn btn-secondary\"><i class=\"fas fa-arrow-left me-1\"></i>Kembali</a>
</div>

<div class=\"row\">
    {{-- Ringkasan --}}
    <div class=\"col-xl-3 col-md-6 mb-4\">
        <div class=\"card border-left-primary shadow h-100 py-2\">
            <div class=\"card-body\">
                <div class=\"row no-gutters align-items-center\">
                    <div class=\"col mr-2\">
                        <div class=\"text-xs font-weight-bold text-primary text-uppercase mb-1\">Stok Saat Ini</div>
                        <div class=\"h5 mb-0 font-weight-bold text-gray-800\">{{ number_format($current_stock) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class=\"col-xl-3 col-md-6 mb-4\">
        <div class=\"card border-left-success shadow h-100 py-2\">
            <div class=\"card-body\">
                <div class=\"row no-gutters align-items-center\">
                    <div class=\"col mr-2\">
                        <div class=\"text-xs font-weight-bold text-success text-uppercase mb-1\">Prediksi 3 Bulan</div>
                        <div class=\"h5 mb-0 font-weight-bold text-gray-800\">{{ number_format($forecasts[2] ?? 0) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class=\"col-xl-3 col-md-6 mb-4\">
        <div class=\"card border-left-warning shadow h-100 py-2\">
            <div class=\"card-body\">
                <div class=\"row no-gutters align-items-center\">
                    <div class=\"col mr-2\">
                        <div class=\"text-xs font-weight-bold text-warning text-uppercase mb-1\">Prediksi 6 Bulan</div>
                        <div class=\"h5 mb-0 font-weight-bold text-gray-800\">{{ number_format($forecasts[5] ?? 0) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class=\"col-xl-3 col-md-6 mb-4\">
        <div class=\"card border-left-info shadow h-100 py-2\">
            <div class=\"card-body\">
                <div class=\"row no-gutters align-items-center\">
                    <div class=\"col mr-2\">
                        <div class=\"text-xs font-weight-bold text-info text-uppercase mb-1\">Rekomendasi Restock</div>
                        <div class=\"h5 mb-0 font-weight-bold {{ $rekomendasi > 0 ? 'text-danger' : 'text-success' }}\">{{ $rekomendasi > 0 ? number_format($rekomendasi) : 'Cukup' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Parameter --}}
<div class=\"row mb-4\">
    <div class=\"col\">
        <div class=\"card shadow\">
            <div class=\"card-body\">
                <h6>Parameter: α = {{ $alpha }}, Periode = {{ $periods }} bulan</h6>
                <p>Data historis: {{ count($historical_data) }} bulan dari stokbarangs</p>
            </div>
        </div>
    </div>
</div>

{{-- Data Historis --}}
<div class=\"row mb-4\">
    <div class=\"col\">
        <div class=\"card shadow\">
            <div class=\"card-header py-3\">
                <h6 class=\"m-0 font-weight-bold text-primary\">Data Historis Stok Bulanan</h6>
            </div>
            <div class=\"card-body\">
                <div class=\"table-responsive\">
                    <table class=\"table table-sm\">
                        <thead>
                            <tr>
                                <th>Bulan/Tahun</th>
                                <th>Stok Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($historical_data as $row)
                                <tr>
                                    <td>{{ $row->periode }}</td>
                                    <td class=\"text-end\">{{ number_format($row->stok_rata, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel SES & Chart --}}
<div class=\"row\">
    <div class=\"col-lg-6\">
        <div class=\"card shadow\">
            <div class=\"card-header py-3\">
                <h6 class=\"m-0 font-weight-bold text-primary\">Perhitungan SES Step-by-Step</h6>
            </div>
            <div class=\"card-body\">
                <div class=\"table-responsive\">
                    <table class=\"table table-sm table-striped\">
                        <thead>
                            <tr>
                                <th>t</th>
                                <th>Actual (A<sub>t</sub>)</th>
                                <th>Forecast (F<sub>t</sub>)</th>
                                <th>Smoothed (S<sub>t</sub>)</th>
                                <th>Error</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ses_calculations as $calc)
                                <tr>
                                    <td>{{ $calc['t'] }}</td>
                                    <td class=\"text-end\">{{ number_format($calc['actual'], 2) }}</td>
                                    <td class=\"text-end\">{{ number_format($calc['forecast'], 2) }}</td>
                                    <td class=\"text-end\">{{ number_format($calc['smoothed'], 2) }}</td>
                                    <td class=\"text-end {{ $calc['error'] > 0 ? 'text-danger' : 'text-success' }}\">{{ number_format($calc['error'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class=\"mt-3 small text-muted\">MSE: {{ number_format($mse, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<script>
window.onload = function () {

    const el = document.getElementById('chart-data');
    const canvas = document.getElementById('prediksiChart');

    if (!el || !canvas) {
        console.log("Chart tidak ditemukan");
        return;
    }

    const labels = JSON.parse(el.dataset.labels || '[]');
    const actual = JSON.parse(el.dataset.actual || '[]');
    const forecast = JSON.parse(el.dataset.forecast || '[]');

    console.log("DATA:", labels, actual, forecast);

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Data Aktual',
                    data: actual,
                    borderWidth: 2
                },
                {
                    label: 'Forecast SES',
                    data: forecast,
                    borderWidth: 2,
                    borderDash: [5,5]
                }
            ]
        },
        options: {
            responsive: true
        }
    });

};
</script>
@endsection -->
