@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<style>
.page-title{
    font-size:2rem;
    font-weight:800;
    color:#0f172a;
}
.page-subtitle{
    color:#64748b;
    font-size:1rem;
}
.user-card{
    border:none;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 8px 24px rgba(15,23,42,.08);
}
.user-card-header{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    color:#fff;
    padding:1rem 1.5rem;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.user-card-header h5{
    margin:0;
    font-weight:700;
}
.btn-add-user{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    border:none;
    border-radius:14px;
    color:#fff;
    padding:.8rem 1.3rem;
    font-weight:600;
    box-shadow:0 8px 18px rgba(37,99,235,.25);
}
.btn-add-user:hover{
    color:#fff;
    transform:translateY(-1px);
}
.table-users{
    margin-bottom:0;
}
.table-users thead th{
    background:#f8fafc;
    color:#334155;
    font-weight:700;
    border:none;
    padding:16px;
}
.table-users tbody td{
    padding:18px 16px;
    vertical-align:middle;
    border-color:#eef2f7;
}
.table-users tbody tr:hover{
    background:#f8fbff;
}
.table-users th:nth-child(1),
.table-users td:nth-child(1){
    width:20%;
}
.table-users th:nth-child(2),
.table-users td:nth-child(2){
    width:25%;
}
.table-users th:nth-child(3),
.table-users td:nth-child(3){
    width:15%;
}
.table-users th:nth-child(4),
.table-users td:nth-child(4){
    width:30%;
}
.user-name{
    font-weight:700;
    color:#0f172a;
}
.user-email{
    color:#64748b;
}
.role-badge{
    padding:.45rem .85rem;
    border-radius:999px;
    font-size:.85rem;
    font-weight:700;
}
.role-admin{
    background:#dbeafe;
    color:#1d4ed8;
}
.role-karyawan{
    background:#dcfce7;
    color:#15803d;
}
.role-pimpinan{
    background:#fef3c7;
    color:#b45309;
}
.action-buttons{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:8px;
    flex-wrap:nowrap;
}
.action-buttons .btn{
    border:none;
    border-radius:10px;
    font-weight:600;
    white-space:nowrap;
    padding:.45rem .8rem;
}
.btn-edit{
    background:#f59e0b;
    color:#fff;
}
.btn-password{
    background:#06b6d4;
    color:#fff;
}
.btn-delete{
    background:#ef4444;
    color:#fff;
}
.btn-edit:hover,
.btn-password:hover,
.btn-delete:hover{
    color:#fff;
}
.empty-state{
    padding:50px 20px;
    text-align:center;
    color:#64748b;
}
.empty-state i{
    font-size:3rem;
    margin-bottom:10px;
    display:block;
}
</style>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>
                Kelola User
            </h2>
            <p class="page-subtitle mb-0">
                Data pengguna sistem admin, karyawan, dan pimpinan.
            </p>
        </div>

        <a href="{{ route('setting.users.create') }}" class="btn btn-add-user">
            <i class="bi bi-person-plus me-2"></i>
            Tambah User
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="card user-card">
        <div class="user-card-header">
            <h5>
                <i class="bi bi-person-vcard-fill me-2"></i>
                Data User
            </h5>
            <div class="fw-semibold">
                Total User: {{ $users->count() }}
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-users align-middle">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr>

                                <td>
                                    <div class="user-name">
                                        {{ $user->name }}
                                    </div>
                                </td>

                                <td>
                                    <div class="user-email">
                                        {{ $user->email }}
                                    </div>
                                </td>

                                <td>
                                    @php
                                        $roleClass = match(strtolower($user->role)){
                                            'admin' => 'role-admin',
                                            'karyawan' => 'role-karyawan',
                                            'pimpinan' => 'role-pimpinan',
                                            default => 'role-admin'
                                        };
                                    @endphp

                                    <span class="role-badge {{ $roleClass }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('setting.users.edit',$user) }}"
                                           class="btn btn-edit btn-sm">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Edit
                                        </a>

                                        <a href="{{ route('setting.users.password',$user) }}"
                                           class="btn btn-password btn-sm">
                                            <i class="bi bi-key me-1"></i>
                                            Password
                                        </a>

                                        <form action="{{ route('setting.users.destroy',$user) }}"
                                              method="POST"
                                              class="m-0"
                                              onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-delete btn-sm">
                                                <i class="bi bi-trash me-1"></i>
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        Belum ada data user.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>
@endsection