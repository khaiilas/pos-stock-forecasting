@extends('layouts.app')

@section('content')

{{-- Alert sukses --}}
@if (session('success'))
    <script>
        Swal.fire({
            title: "Berhasil!",
            text: "{{ session('success') }}",
            icon: "success"
        });
    </script>
@endif

<!-- Judul Halaman -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h3 class="h3 mb-0 text-gray-800"><strong>Data Stok Barang</strong></h3>
</div>

<!-- Filter Form -->
<form method="GET" action="{{ route('stokbarang.index') }}" class="mb-4">
    <div class="row g-3 align-items-center">
        {{-- Filter Kategori --}}
        <div class="col-auto">
            <label for="kategori" class="col-form-label">Kategori:</label>
        </div>
        <div class="col-md-2">
            <select name="kategori" id="kategori" class="form-select">
                <option value="">-- Semua Kategori --</option>
                <option value="baju" {{ request('kategori') == 'baju' ? 'selected' : '' }}>Baju</option>
                <option value="celana" {{ request('kategori') == 'celana' ? 'selected' : '' }}>Celana</option>
                <option value="rok" {{ request('kategori') == 'rok' ? 'selected' : '' }}>Rok</option>
                <option value="atribut" {{ request('kategori') == 'atribut' ? 'selected' : '' }}>Atribut</option>
            </select>
        </div>

        <!-- {{-- Filter Status --}} -->
        <div class="col-auto">
            <label for="status" class="col-form-label">Status Stok:</label>
        </div>
        <div class="col-md-2">
            <select name="status" id="status" class="form-select">
                <option value="">-- Semua Status --</option>
                <option value="aman" {{ request('status') == 'aman' ? 'selected' : '' }}>Stok Aman</option>
                <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
            </select>
        </div>

        <!-- {{-- Tombol --}} -->
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
        </div>
    </div>
</form>

<!-- Table -->
<div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kode</th>
                            <th>Stok</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($stokbarangs as $item)
                            <tr>
                                <td class="text-center">{{ ($stokbarangs->currentPage() - 1) * $stokbarangs->perPage() + $loop->iteration }}</td>
                                <td class="text-center">{{ $item->name }}</td>
                                <td class="text-center">{{ $item->code }}</td>
                                <td class="text-center">{{ $item->stock }}</td>
                                <td class="text-center">{{ $item->category->name }}</td>
                                <td class="text-center">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($item->stock > 10)
                                        <span class="badge bg-success">Stok Aman</span>
                                    @elseif($item->stock > 0)
                                        <span class="badge bg-warning text-dark">Stok Menipis</span>
                                    @else
                                        <span class="badge bg-danger">Stok Habis</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="/stokbarang/edit/{{ $item->id }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#confirmationDelete-{{ $item->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @include('pages.stokbarang.confirmation-delete')
                        @empty
                            <tr>
                                <td colspan="8">
                                    <p class="pt-3 text-center">Tidak ada data barang</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="card-footer text-center">
                {{ $stokbarangs->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
