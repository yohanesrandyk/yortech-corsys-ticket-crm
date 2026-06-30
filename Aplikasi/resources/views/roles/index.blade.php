@extends('layouts.app')

@section('title', 'Roles')

@section('content')
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="text-uppercase small fw-bolder mb-2">System</div>
                    <div class="font-size-h2 font-weight-bolder mb-2">Kelola role</div>
                    <div class="text-white-50">Role menentukan kelompok akses utama user.</div>
                </div>
                <div class="custom-pill mt-3 mt-lg-0">{{ $roles->count() }} Role</div>
            </div>
        </div>
    </div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title"><h3 class="card-label font-weight-bolder text-dark">LIST ROLE<span class="d-block text-muted pt-2 font-size-sm">{{ $roles->count() }} data role</span></h3></div>
            <div class="card-toolbar"><a href="{{ route('roles.create') }}" class="btn btn-dark font-weight-bolder btn-sm"><i class="bi bi-plus-lg mr-1"></i>Tambah Role</a></div>
        </div>
        <div class="card-body">
            <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                <thead><tr class="text-uppercase"><th>Kode</th><th>Nama</th><th>Scope Data</th><th>Permissions</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>{{ $role->code }}</td>
                            <td>{{ $role->name }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $role->data_scope ?: 'all')) }}</td>
                            <td>{{ $role->permissions->pluck('code')->implode(', ') ?: '-' }}</td>
                            <td nowrap class="text-right">
                                <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-icon btn-light-primary mr-2" title="Edit role" aria-label="Edit role">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('roles.destroy', $role->id) }}" class="d-inline" onsubmit="return confirm('Hapus role ini?')">@csrf<button class="btn btn-sm btn-icon btn-light-danger" title="Hapus role" aria-label="Hapus role"><i class="bi bi-trash"></i></button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-10">Belum ada data role.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
