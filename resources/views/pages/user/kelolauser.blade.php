@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Judul Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800 font-weight-bold">Kelola User</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total User
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $totalUser }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Total Admin
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $totalAdmin }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Total Kasir
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $totalKasir }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Tambah -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <a href="{{ route('users.create') }}" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah User
        </a>
    </div>

    <!-- Tabel User -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Password</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                    <tr class="text-center">
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role == 'admin')
                                <span class="badge bg-success">
                                    {{ $user->role }}
                                </span>
                            @elseif($user->role == 'kasir')
                                <span class="badge bg-warning text-dark">
                                    {{ $user->role }}
                                </span>
                            @endif
                        </td>
                        <!-- Password Tidak ditampilkan -->
                        <td>
                            <span class="badge bg-secondary">
                                Terenkripsi
                            </span>
                        </td>

                        <td>
                            <!-- Edit -->
                            <a href="{{ route('users.edit', $user->id) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-pen"></i>
                            </a>

                            <!-- Reset Password -->
                            <form action="{{ route('users.reset', $user->id) }}" 
                                  method="POST" 
                                  style="display:inline;">
                                @csrf
                                <button class="btn btn-info btn-sm">
                                    Reset
                                </button>
                            </form>

                            <!-- Hapus -->
                            <form action="{{ route('users.destroy', $user->id) }}" 
                                method="POST" 
                                style="display:inline;"
                                onsubmit="return confirm('Yakin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Data user belum tersedia
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection