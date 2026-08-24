<!DOCTYPE html>
<html>
    <head>
        <title>Struk</title>
        <style>
            body {
                font-family: monospace;
                width: 300px;
                margin: auto;
                font-size: 12px;
            }

            .text-center {
                text-align: center;
            }

            .line {
                border-top: 1px dashed #000;
                margin: 5px 0;
            }

            .row {
                display: flex;
                justify-content: space-between;
            }

            .bold {
                font-weight: bold;
            }

            .small {
                font-size: 11px;
            }

            .total {
                font-size: 14px;
                font-weight: bold;
            }

            .no-print {
                margin-top: 10px;
            }

            @media print {
                .no-print {
                    display: none !important;
                }

                body {
                    margin: 0;
                }
            }
        </style>
    </head>

    <body onload="window.print()">

        <!-- HEADER -->
        <div class="text-center">
            <div class="bold" style="font-size:16px;">TOKO SERAGAM RIZKY</div>

            <div class="line"></div>

            <div>No: {{ $transaksi->no_transaksi }}</div>
            <div>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y H:i') }}</div>
        </div>

        <div class="line"></div>

        <!-- LIST BARANG  -->
        @foreach($transaksi->detailTransaksis as $item)
        <div>
            <div class="bold">{{ $item->barang->name ?? '-' }}</div>

            <div class="row small">
                <div>{{ $item->jumlah }} x {{ number_format($item->harga) }}</div>
                <div>{{ number_format($item->subtotal) }}</div>
            </div>
        </div>
        <div class="line"></div>
        @endforeach

        <!-- TOTAL -->
        <div class="row total">
            <div>TOTAL</div>
            <div>Rp {{ number_format($transaksi->total) }}</div>
        </div>

        <div class="line"></div>

        <div class="small">
            <div class="row">
                <div>Metode Pembayaran</div>
                <div>{{ strtoupper($transaksi->metode ?? '-') }}</div>
            </div>

            @php
                $metode = strtolower(trim($transaksi->metode));
            @endphp

            @if($metode === 'cash')
                <div class="row">
                    <div>Bayar</div>
                    <div>Rp {{ number_format($transaksi->bayar) }}</div>
                </div>

                <div class="row">
                    <div>Kembali</div>
                    <div>Rp {{ number_format($transaksi->kembalian) }}</div>
                </div>
            @endif
        </div>

        <div class="line"></div>

        <!-- FOOTER -->
        <div class="text-center small">
            <p>TERIMA KASIH ATAS KUNJUNGAN ANDA</p>
            <p>Barang yang sudah dibeli</p>
            <p>tidak dapat dikembalikan</p>
        </div>

        <!-- BUTTON TRANSAKSI BARU -->
        <div class="no-print text-center">
            <a href="{{ route('kasir.index') }}" style="padding:6px 10px; background:#4e73df; color:#fff; text-decoration:none; border-radius:4px;">
                Transaksi Baru
            </a>
        </div>

    </body>
</html>