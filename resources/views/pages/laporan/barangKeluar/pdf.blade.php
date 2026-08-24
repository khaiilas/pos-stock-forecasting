<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h2, .header h3 {
            margin: 0;
        }

        .info {
            margin-top: 10px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 6px;
        }

        th {
            background-color: #f2f2f2; /* lebih aman untuk PDF */
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h2><strong>LAPORAN TRANSAKSI</strong></h2>
        <h3>Toko Seragam Rizky</h3>
    </div>

    <!-- INFO -->
    <div class="info">
    <strong>Periode:</strong>
        @if($request->filter == 'bulanan' && $request->month && $request->year)
            {{ \Carbon\Carbon::createFromFormat('m', $request->month)->translatedFormat('F') }}
            {{ $request->year }}
        @elseif($request->filter == 'harian' && $request->tanggal)
            {{ \Carbon\Carbon::parse($request->tanggal)->format('d F Y') }}
        @else
            -
        @endif
    </div>

    <!-- TABEL -->
    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:15%">Tanggal</th>
                <th style="width:30%">Nama Barang</th>
                <th style="width:15%">Kode</th>
                <th style="width:10%">Qty</th>
                <th style="width:12%">Harga</th>
                <th style="width:13%">Total</th>
            </tr>
        </thead>

        <tbody>
            @php
                $totalQty = 0;
                $grandTotal = 0;
            @endphp

            @foreach($barangs as $index => $item)
                @php
                    $harga = $item->stokbarang->harga ?? 0;
                    $total = $harga * $item->jumlah_keluar;

                    $totalQty += $item->jumlah_keluar;
                    $grandTotal += $total;
                @endphp

                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
                    </td>
                    <td>{{ $item->stokbarang->barang->name ?? '-' }}</td>
                    <td class="text-center">{{ $item->stokbarang->barang->code ?? '-' }}</td>
                    <td class="text-center">{{ $item->jumlah_keluar }}</td>
                    <td class="text-end">
                        Rp{{ number_format($harga, 0, ',', '.') }}
                    </td>
                    <td class="text-end">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>

        <!-- TOTAL -->
        <tfoot>
            <tr>
                <td colspan="4" class="text-end"><strong>Total</strong></td>
                <td class="text-center"><strong>{{ $totalQty }}</strong></td>
                <td></td>
                <td class="text-end">
                    <strong>Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong>
                </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>