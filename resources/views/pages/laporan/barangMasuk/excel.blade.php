<table>
    <tr>
        <th colspan="6" style="font-size:16px; text-align:center;">
            LAPORAN BARANG MASUK
        </th>
    </tr>

    <tr>
        <th colspan="6" style="font-size:13px; text-align:center;">
            TOKO SERAGAM RIZKY
        </th>
    </tr>

    <tr></tr>

    <tr>
        <td><strong>Periode</strong></td>
        <td colspan="5">
            {{ \Carbon\Carbon::createFromFormat('m', $month)->translatedFormat('F') }}
            {{ $year }}
        </td>
    </tr>

    <tr></tr>

    <thead>
        <tr>
            <th class="text-center">No</th>
            <th class="text-center">Tanggal</th>
            <th class="text-center">Nama Barang</th>
            <th class="text-center">Kode</th>
            <th class="text-center">Qty Masuk</th>
            <th class="text-center">Kategori</th>
        </tr>
    </thead>

    <tbody>
        @php $totalStok = 0; @endphp

        @foreach($barangs as $index => $barang)
            @php $totalStok += $barang->stock; @endphp

            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($barang->created_at)->format('d/m/Y') }}</td>
                <td class="text-center">{{ $barang->name }}</td>
                <td class="text-center">{{ $barang->code }}</td>
                <td class="text-center">{{ $barang->stock }}</td>
                <td class="text-center">{{ $barang->category->name ?? '-' }}</td>
            </tr>
        @endforeach

        <tr>
            <td colspan="4" style="text-align:right;"><strong>Total Barang Masuk</strong></td>
            <td><strong>{{ $totalStok }}</strong></td>
            <td></td>
        </tr>

        <tr></tr>

        <tr>
            <td colspan="6">
                <em>*Stok 0 menunjukkan barang tidak berhasil masuk atau dibatalkan.</em>
            </td>
        </tr>
    </tbody>
</table>