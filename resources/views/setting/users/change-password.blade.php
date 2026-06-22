@extends('layouts.app')

@section('title', 'Ganti Password')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-4">Ganti Password User</h3>

            <p class="text-muted">User: {{ $user->name }} ({{ $user->email }})</p>

            <form method="POST" action="{{ route('setting.users.password.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>

                <button class="btn btn-primary">Simpan Password</button>
                <a href="{{ route('setting.users.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection