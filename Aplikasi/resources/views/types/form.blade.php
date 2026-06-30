@extends('layouts.app')

@section('title', $isEdit ? 'Edit Issue Type' : 'Tambah Issue Type')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">{{ $isEdit ? 'EDIT ISSUE TYPE' : 'TAMBAH ISSUE TYPE' }}
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('types.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali</a>
            </div>
        </div>
        <form method="POST" action="{{ $isEdit ? route('types.update', $type->jns_ticket) : route('types.store') }}">
            @csrf
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-4">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <div class="row">
                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                        <label class="font-weight-bold">Nama Issue Type <span class="text-danger">*</span></label>
                        <input type="text" name="keterangan" value="{{ old('keterangan', $type->keterangan) }}"
                            class="form-control" required maxlength="50">
                    </div>
                    <div class="form-group mb-0 col-lg-6 col-md-6 col-sm-12">
                        <label class="font-weight-bold">SLA Target <span
                                class="text-muted font-weight-normal">(opsional)</span></label>
                        <div class="input-group">
                            <input type="number" name="sla_days" min="1" max="365"
                                value="{{ old('sla_days', $type->sla_days) }}" class="form-control"
                                placeholder="Kosongkan jika tidak ada">
                            <div class="input-group-append"><span class="input-group-text">hari</span></div>
                        </div>
                        <small class="text-muted">Jumlah hari maksimal penyelesaian ticket jenis ini. Digunakan untuk SLA
                            Breach
                            Report.</small>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                <div class="text-muted font-size-sm py-2">Issue type digunakan untuk mengklasifikasikan jenis masalah pada
                    ticket.</div>
                <button
                    class="btn btn-dark font-weight-bolder">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Issue Type' }}</button>
            </div>
        </form>
    </div>
@endsection