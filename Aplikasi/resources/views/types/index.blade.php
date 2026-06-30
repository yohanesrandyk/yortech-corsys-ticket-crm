@extends('layouts.app')

@section('title', 'Issue Types')

@section('content')
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body  p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="text-uppercase small fw-bolder mb-2">Master Data</div>
                    <div class="font-size-h2 font-weight-bolder mb-2">Kelola issue type</div>
                    <div class="text-white-50">Issue type membantu klasifikasi masalah pada ticket.</div>
                </div>
                <div class="custom-pill mt-3 mt-lg-0">{{ $types->count() }} Type</div>
            </div>
        </div>
    </div>
    <div class="card card-custom gutter-b"><div class="card-header flex-wrap"><div class="card-title"><h3 class="card-label font-weight-bolder text-dark">LIST ISSUE TYPE<span class="d-block text-muted pt-2 font-size-sm">{{ $types->count() }} data issue type</span></h3></div><div class="card-toolbar"><a href="{{ route('types.create') }}" class="btn btn-dark font-weight-bolder btn-sm"><i class="bi bi-plus-lg mr-1"></i>Tambah Issue Type</a></div></div><div class="card-body"><table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable"><thead><tr class="text-uppercase"><th>Kode</th><th>Nama</th><th class="text-right">Aksi</th></tr></thead><tbody>
        @forelse($types as $type)
            <tr><td>{{ $type->jns_ticket }}</td><td>{{ $type->keterangan }}</td><td nowrap class="text-right"><a href="{{ route('types.edit', $type->jns_ticket) }}" class="btn btn-sm btn-icon btn-light-primary mr-2" title="Edit issue type" aria-label="Edit issue type"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('types.destroy', $type->jns_ticket) }}" class="d-inline" onsubmit="return confirm('Hapus issue type ini?')">@csrf<button class="btn btn-sm btn-icon btn-light-danger" title="Hapus issue type" aria-label="Hapus issue type"><i class="bi bi-trash"></i></button></form></td></tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted py-10">Belum ada data issue type.</td></tr>
        @endforelse
    </tbody></table></div></div>
@endsection
