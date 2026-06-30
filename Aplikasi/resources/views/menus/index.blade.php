@extends('layouts.app')

@section('title', 'Menus')

@section('content')
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="text-uppercase small fw-bolder mb-2">System</div>
                    <div class="font-size-h2 font-weight-bolder mb-2">Kelola menu</div>
                    <div class="text-white-50">Menu menentukan navigasi sidebar berdasarkan permission yang dimiliki role user.</div>
                </div>
                <div class="custom-pill mt-3 mt-lg-0">{{ $menus->count() }} Menu</div>
            </div>
        </div>
    </div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title"><h3 class="card-label font-weight-bolder text-dark">LIST MENU<span class="d-block text-muted pt-2 font-size-sm">{{ $menus->count() }} data menu</span></h3></div>
            <div class="card-toolbar"><a href="{{ route('menus.create') }}" class="btn btn-dark font-weight-bolder btn-sm"><i class="bi bi-plus-lg mr-1"></i>Tambah Menu</a></div>
        </div>
        <div class="card-body">
            <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                <thead><tr class="text-uppercase"><th>Kode</th><th>Nama</th><th>Route</th><th>Parent</th><th>Aktif</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse($menus as $menu)
                        <tr>
                            <td>{{ $menu->code }}</td>
                            <td>{{ $menu->name }}</td>
                            <td>{{ $menu->route_name ?: '-' }}</td>
                            <td>{{ $menu->parent?->name ?: '-' }}</td>
                            <td>{{ $menu->is_active ? 'Ya' : 'Tidak' }}</td>
                            <td nowrap class="text-right">
                                <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-icon btn-light-primary mr-2" title="Edit menu" aria-label="Edit menu">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('menus.destroy', $menu->id) }}" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">@csrf<button class="btn btn-sm btn-icon btn-light-danger" title="Hapus menu" aria-label="Hapus menu"><i class="bi bi-trash"></i></button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-10">Belum ada data menu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
