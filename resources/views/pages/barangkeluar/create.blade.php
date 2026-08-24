@extends('layouts.app')

@section('content')

    @if (session('error'))
        <script>
            Swal.fire({
                title: "Gagal!",
                text: "{{ session('error') }}",
                icon: "error"
            })
        </script>
    @endif

    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Tambah Barang Keluar</h1>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('barangkeluar.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="nama">Nama Barang</label>
                        <select name="stokbarang_id" id="stokbarang_id" class="form-control 
                        @error('stokbarang_id') is-invalid @enderror" onchange="updateInfo()">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($stokbarangs as $stok)
                                <option value="{{ $stok->id }}" 
                                    data-kode="{{ $stok->barang->code }}" 
                                    data-stok="{{ $stok->stock }}">
                                    {{ $stok->barang->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('stokbarang_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div id="info-barang" class="mt-2" style="display:none;">
                        <p><strong>Kode:</strong> <span id="kode-barang"></span></p>
                        <p><strong>Stok Tersedia:</strong> <span id="stok-barang"></span></p>
                    </div>
                    <script>
                        function updateInfo() {
                            const select = document.getElementById('stokbarang_id');
                            const selected = select.options[select.selectedIndex];

                            const kode = selected.getAttribute('data-kode');
                            const stok = selected.getAttribute('data-stok');

                            if (kode !== null && stok !== null && kode !== "" && stok !== "") {
                                document.getElementById('kode-barang').textContent = kode;
                                document.getElementById('stok-barang').textContent = stok;
                                document.getElementById('info-barang').style.display = 'block';
                            } else {
                                document.getElementById('info-barang').style.display = 'none';
                            }
                        }
                    </script>
                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control 
                        @error('jumlah') is-invalid @enderror">
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap:10px">
                            <a href="{{ route('barangkeluar.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection