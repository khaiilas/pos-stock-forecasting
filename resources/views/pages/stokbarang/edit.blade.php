@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Ubah Data Barang</h1>
    </div>

    <div class="row">
        <div class="col">
            <form action="/stokbarang/{{ $stokbarang->id }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="name">Nama Barang</label>
                            <input type="text" name="name" id="name" class="form-control 
                            @error('name') is-invalid @enderror" value="{{ old('name', $stokbarang->name) }}">
                            @error('name')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="code">Kode</label>
                            <input type="text" name="code" id="code" class="form-control
                            @error('code') is-invalid @enderror" value="{{ old('code', $stokbarang->code) }}">
                            @error('code')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="stock">Stok Barang</label>
                            <input type="number" name="stock" id="stock" class="form-control
                            @error('stock') is-invalid @enderror" value="{{ old('stock', $stokbarang->stock) }}">
                            @error('stock')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="category_id">Kategori</label>
                            <select name="category_id" id="category_id" class="form-control
                            @error('category_id') is-invalid @enderror">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id}}" {{ $stokbarang->category_id === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="stock">Harga</label>
                            <input type="number" name="harga" id="harga" class="form-control
                            @error('harga') is-invalid @enderror"  value="{{ old('harga', rtrim(rtrim(number_format($stokbarang->harga, 2, '.', ''), '0'), '.')) }}">
                            @error('harga')
                                <span class="invalid-feedback">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap:10px">
                            <a href="/stokbarang" class="btn btn-outline-secondary">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection