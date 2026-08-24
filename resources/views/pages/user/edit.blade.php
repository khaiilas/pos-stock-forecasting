@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit User</h3>

    <form method="POST" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="name" value="{{ $user->name }}" class="form-control">
        </div>

        <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="form-control">
        </div>

        <div class="mb-2">
            <label>Role</label>
            <select name="role_id" class="form-control">
                <option value="1" {{ $user->role_id == 1 ? 'selected' : '' }}>Admin</option>
                <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>Kasir</option>
            </select>
        </div>

        <hr>

        <div class="mb-2">
            <label>Password Baru (opsional)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-2">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <small class="text-muted">
            Kosongkan jika tidak ingin mengubah password
        </small>

        <br><br>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection