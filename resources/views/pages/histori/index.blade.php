@extends('layouts.app')

@section('content')
<h3>Histori Transaksi</h3>

<form method="GET" class="mb-3">
    <div class="row">

        <div class="col-md-4">
            <input type="date" name="tanggal" class="form-control"
                   value="{{ request('tanggal') }}">
        </div>

        <div class="col-md-4">
            <button class="btn btn-primary">Filter</button>
            <a href="/histori" class="btn btn-secondary">Reset</a>
        </div>

    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksis as $trx)
        <tr>
            <td>{{ $loop->iteration }}</td>

            {{-- 🔥 KLIK KE STRUK --}}
            <td>
                <a href="{{ route('kasir.struk', $trx->id) }}" target="_blank">
                    {{ $trx->no_transaksi }}
                </a>
            </td>

            <td>{{ $trx->tanggal }}</td>
            <td>{{ $trx->user->name ?? '-' }}</td>
            <td>Rp {{ number_format($trx->total) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection