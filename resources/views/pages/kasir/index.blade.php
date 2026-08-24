@extends('layouts.app')

@section('content')
 <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><strong>Kasir</strong></h1>
</div>

<!-- Histori  -->
<a class="nav-link menu-link" href="/histori">
    <i class="fa fa-folder-open icon"></i>
    <span>Histori Transaksi</span>
</a>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<div class="row">
    <!-- LIST BARANG -->
    <div class="col-lg-8 mb-4">
        <form method="GET">
            <div class="card shadow mb-3">
                <div class="card-header">
                    <strong>Cari Barang</strong>
                </div>
                <div class="card-body d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}">
                    <button class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>

        <div class="card shadow">
            <div class="card-header">
                <strong>Stok Barang</strong>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Kode</th>
                            <th class="text-center">Nama</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stokbarangs as $item)
                            <tr>
                                <td class="text-center">{{ $item->barang->code ?? '-' }}</td>
                                <td class="text-center">{{ $item->name }}</td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $item->stock > 10 ? 'success' : 'warning' }}">
                                        {{ $item->stock }}
                                    </span>
                                </td >
                                <td class="text-center">Rp {{ number_format($item->harga) }}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-success btn-sm add-item"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-kode="{{ $item->barang->code }}"
                                        data-harga="{{ $item->harga }}"
                                        data-stok="{{ $item->stock }}">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $stokbarangs->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>

    <!-- KERANJANG -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 sticky-top"
            style="top: 20px;">
            <!-- HEADER -->
            <div class="card-header bg-white border-0 pt-4 pb-3 rounded-top-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                        Keranjang
                    </h5>
                    <span class="badge bg-danger rounded-pill px-3 py-2 text-white"
                        id="cart-count">
                        0
                    </span>
                </div>
            </div>
            <!-- BODY -->
            <div class="card-body">
                <!-- ITEM CART -->
                <div id="cart-items"
                    style="max-height: 350px; overflow-y:auto;">
                </div>
                <hr>
                <!-- TOTAL -->
                <div class="d-flex justify-content-between mb-3">
                    <span class="fw-semibold">
                        Total
                    </span>
                    <h5 class="fw-bold text-primary mb-0"
                        id="cart-total">
                        Rp 0
                    </h5>
                </div>
                <!-- BUTTON -->
                <button id="checkout"
                        class="btn btn-success w-100 rounded-3 py-3 fw-bold shadow-sm"
                        disabled>
                    <i class="fas fa-credit-card me-2"></i>
                    Proses Transaksi
                </button>
            </div>
        </div>
    </div>

    <!-- FORM -->
    <form id="form-transaksi"
        method="POST"
        action="{{ route('kasir.store') }}">
        @csrf
        <input type="hidden"
            name="metode"
            id="input-metode">
        <input type="hidden"
            name="bayar"
            id="input-bayar">
    </form>

    <!-- MODAL PEMBAYARAN -->
    <div class="modal fade"
        id="modalBayar">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold">
                        <i class="fa fa-credit-card" aria-hidden="true"></i>
                        Pembayaran
                    </h5>
                    <button class="btn-close"
                            data-dismiss="modal">
                    </button>
                </div>

                <!-- BODY -->
                <div class="modal-body p-4">
                    <!-- METODE -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Metode Pembayaran
                        </label>
                        <select id="metode"
                                class="form-select rounded-3">
                            <option value="cash">
                                Cash
                            </option>
                            <option value="QRIS">
                                QRIS
                            </option>
                        </select>
                    </div>

                    <!-- CASH -->
                    <div id="cash-area">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Uang Bayar
                            </label>
                            <input type="number"
                                id="bayar"
                                class="form-control rounded-3"
                                placeholder="Masukkan nominal">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Kembalian
                            </label>
                            <input type="text"
                                id="kembalian"
                                class="form-control rounded-3 bg-light fw-bold text-success"
                                readonly>
                        </div>
                    </div>

                    <!-- QRIS -->
                    <div id="QRIS-area" style="display:none;">
                        <div class="text-center">
                            <label class="form-label fw-semibold">
                                Scan QR untuk Pembayaran
                            </label>
                            <div class="border rounded-3 p-3 bg-light">
                                <img src="{{ asset('picture/QRIS.jpeg') }}"
                                    alt="QRIS"
                                    class="img-fluid"
                                    style="max-width:220px;">
                            </div>
                            <small class="text-muted">
                                Silakan scan QR menggunakan aplikasi pembayaran digital.
                            </small>
                        </div>
                    </div>

                    <!-- TOTAL -->
                    <div class="bg-light rounded-3 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Total Pembayaran</span>
                            <h4 class="fw-bold text-primary mb-0"
                                id="total-bayar">
                                Rp 0
                            </h4>
                        </div>
                    </div>
                </div>

                <!-- FOOTER -->
                <div class="modal-footer border-0 p-4 pt-0">
                    <button id="submitTransaksi"
                            class="btn btn-success w-100 rounded-3 py-3 fw-bold">
                        <i class="fas fa-check-circle me-2"></i>
                        Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// tambah item
$(document).on('click', '.add-item', function() {
    let item = {
        id: $(this).data('id'),
        name: $(this).data('name'),
        kode: $(this).data('kode'),
        harga: parseInt($(this).data('harga')),
        stok: parseInt($(this).data('stok')),
        jumlah: 1
    };

    let index = cart.findIndex(i => i.id == item.id);

    if (index >= 0) {
        if (cart[index].jumlah >= item.stok) {
            alert('Stok habis');
            return;
        }
        cart[index].jumlah++;
    } else {
        cart.push(item);
    }

    renderCart();
});

function renderCart() {
    let html = '';
    let total = 0;

    cart.forEach((item, i) => {

        let sub = item.harga * item.jumlah;
        total += sub;

        html += `
        <div class="border rounded-3 p-3 mb-3 shadow-sm">

            <!-- NAMA BARANG -->
            <div class="fw-semibold mb-1">
                ${item.kode} - ${item.name}
            </div>

            <!-- HARGA -->
            <small class="text-muted">
                ${item.jumlah} x Rp ${item.harga.toLocaleString('id-ID')}
            </small>

            <!-- QTY + TOTAL -->
            <div class="d-flex justify-content-between align-items-center mt-3">

                <!-- BUTTON -->
                <div class="d-flex align-items-center gap-2">

                    <button onclick="kurangItem(${i})"
                            class="btn btn-warning btn-sm">
                        -
                    </button>

                    <span class="fw-bold mx-2">
                        ${item.jumlah}
                    </span>

                    <button onclick="tambahItem(${i})"
                            class="btn btn-success btn-sm">
                        +
                    </button>

                </div>

                <!-- TOTAL PER ITEM -->
                <div class="fw-bold text-primary">
                    Rp ${sub.toLocaleString('id-ID')}
                </div>

            </div>
        </div>
        `;
    });

    $('#cart-items').html(html);

    $('#cart-total').text(
        'Rp ' + total.toLocaleString('id-ID')
    );

    $('#cart-count').text(cart.length);

    $('#checkout').prop(
        'disabled',
        cart.length === 0
    );

    buildForm();

    localStorage.setItem(
        'cart',
        JSON.stringify(cart)
    );
}

function kurangItem(i) {

    if (cart[i].jumlah > 1) {
        cart[i].jumlah--;
    } else {
        cart.splice(i, 1);
    }

    renderCart();
}

function tambahItem(i) {
    if (cart[i].jumlah >= cart[i].stok) {
        alert('Stok habis');
        return;
    }
    cart[i].jumlah++;
    renderCart();
}

function buildForm() {
    let form = $('#form-transaksi');
    form.find('input[name^="items"]').remove();
    cart.forEach((item, i) => {
        form.append(`<input type="hidden" name="items[${i}][stokbarang_id]" value="${item.id}">`);
        form.append(`<input type="hidden" name="items[${i}][jumlah]" value="${item.jumlah}">`);
        form.append(`<input type="hidden" name="items[${i}][harga]" value="${item.harga}">`);
    });
}

$('#checkout').click(function () {

    let total = 0;

    cart.forEach(item => {
        total += item.harga * item.jumlah;
    });

    $('#total-bayar').text(
        'Rp ' + total.toLocaleString('id-ID')
    );

    $('#qr-total').text(
        'Rp ' + total.toLocaleString('id-ID')
    );

    // default saat modal dibuka
    $('#metode').trigger('change');

    $('#modalBayar').modal('show');

});

$('#bayar').on('keyup', function() {
    let total = 0;
    cart.forEach(item => {
        total += item.harga * item.jumlah;
    });
    let bayar = parseInt($(this).val()) || 0;
    let kembali = bayar - total;

    $('#kembalian').val('Rp ' + (kembali > 0 ? kembali.toLocaleString() : 0));
});

$('#metode').change(function () {

    let total = 0;

    cart.forEach(item => {
        total += item.harga * item.jumlah;
    });

    if ($(this).val() === 'cash') {

        $('#cash-area').show();
        $('#QRIS-area').hide();

    } else {

        $('#cash-area').hide();
        $('#QRIS-area').show();

        $('#qr-total').text(
            'Rp ' + total.toLocaleString('id-ID')
        );
    }

});

$('#submitTransaksi').click(function() {
    let metode = $('#metode').val();
    let bayar = parseInt($('#bayar').val()) || 0;
    let total = 0;
    cart.forEach(item => {
        total += item.harga * item.jumlah;
    });
    // validasi cash
    if (metode === 'cash' && bayar < total) {
        alert('Uang kurang!');
        return;
    }
    $('#input-metode').val(metode);
    $('#input-bayar').val(bayar);

    localStorage.removeItem('cart');
    $('#form-transaksi').submit();
});

window.onload = function() {
    renderCart();
};
</script>
@endsection