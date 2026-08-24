<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang Masuk</title>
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
            margin: 10px 0 15px 0;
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
            background-color: #f2f2f2; /* aman untuk PDF */
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: right;
        }

        .note {
            margin-top: 10px;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h2><strong>LAPORAN BARANG MASUK</strong></h2>
        <h3>Toko Seragam Rizky</h3>
    </div>

    <!-- PERIODE -->
    <div class="info">
        <strong>Periode:</strong> 
        {{ \Carbon\Carbon::createFromFormat('m', $request->month)->translatedFormat('F') }} 
        {{ $request->year }}
    </div>

    <!-- TABEL -->
    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:15%">Tanggal</th>
                <th style="width:30%">Nama Barang</th>
                <th style="width:15%">Kode</th>
                <th style="width:10%">Qty Masuk</th>
                <th style="width:25%">Kategori</th>
            </tr>
        </thead>

        <tbody>
            @php
                $totalStok = 0;
            @endphp

            @foreach($barangs as $barang)
                @php
                    $totalStok += $barang->stock;
                @endphp

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($barang->created_at)->format('d/m/Y') }}
                    </td>
                    <td>{{ $barang->name }}</td>
                    <td class="text-center">{{ $barang->code }}</td>
                    <td class="text-center">{{ $barang->stock }}</td>
                    <td class="text-center">{{ $barang->category->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>

        <!-- TOTAL -->
        <tfoot>
            <tr>
                <td colspan="4" class="text-end"><strong>Total</strong></td>
                <td class="text-center"><strong>{{ $totalStok }}</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <!-- CATATAN -->
    <p class="note">
        <em>*Stok bernilai 0 menunjukkan barang tidak berhasil masuk atau dibatalkan.</em>
    </p>

</body>
</html>