@extends('layouts.app')

@section('title', 'Permissions')

@section('content')
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="text-uppercase small fw-bolder mb-2">System</div>
                    <div class="font-size-h2 font-weight-bolder mb-2">Kelola permission</div>
                    <div class="text-white-50">Permission mengatur kemampuan spesifik yang bisa diberikan ke role.</div>
                </div>
                <div class="custom-pill mt-3 mt-lg-0">{{ $permissions->count() }} Permission</div>
            </div>
        </div>
    </div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title"><h3 class="card-label font-weight-bolder text-dark">LIST PERMISSION<span class="d-block text-muted pt-2 font-size-sm">{{ $permissions->count() }} data permission</span></h3></div>
            <div class="card-toolbar"><a href="{{ route('permissions.create') }}" class="btn btn-dark font-weight-bolder btn-sm"><i class="bi bi-plus-lg mr-1"></i>Tambah Permission</a></div>
        </div>
        <div class="card-body">
            <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                <thead><tr class="text-uppercase"><th>Kode</th><th>Nama</th><th>Roles</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse($permissions as $permission)
                        <tr>
                            <td>{{ $permission->code }}</td>
                            <td>{{ $permission->name }}</td>
                            <td>{{ $permission->roles->pluck('code')->implode(', ') ?: '-' }}</td>
                            <td nowrap class="text-right">
                                <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-sm btn-icon btn-light-primary mr-2" title="Edit permission" aria-label="Edit permission">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('permissions.destroy', $permission->id) }}" class="d-inline" onsubmit="return confirm('Hapus permission ini?')">@csrf<button class="btn btn-sm btn-icon btn-light-danger" title="Hapus permission" aria-label="Hapus permission"><i class="bi bi-trash"></i></button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-10">Belum ada data permission.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
