<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }
    th, td {
        border: 1px solid black;
        padding: 6px;
    }
    th {
        background-color: #f2f2f2;
    }
    .text-center {
        text-align: center;
    }
    .text-end {
        text-align: right;
    }
</style>

<table>
    <thead>
        <!-- JUDUL -->
        <tr>
            <th colspan="7" class="text-center" style="font-size:16px;">
                <strong>LAPORAN TRANSAKSI</strong>
            </th>
        </tr>
        <tr>
            <th colspan="7" class="text-center">
                Periode:
                @if($filter == 'bulanan' && $month && $year)
                    {{ \Carbon\Carbon::createFromFormat('m', $month)->translatedFormat('F') }} {{ $year }}
                @elseif($filter == 'harian' && $tanggal)
                    {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}
                @else
                    -
                @endif
            </th>
        </tr>

        <!-- HEADER TABEL -->
        <tr>
            <th class="text-center">No</th>
            <th class="text-center">Tanggal</th>
            <th class="text-center">Nama Barang</th>
            <th class="text-center">Kode</th>
            <th class="text-center">Qty</th>
            <th class="text-center">Harga</th>
            <th class="text-center">Total</th>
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

    <!-- FOOTER TOTAL -->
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