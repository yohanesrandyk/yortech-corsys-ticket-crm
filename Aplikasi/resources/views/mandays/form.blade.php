@extends('layouts.app')

@section('title', $isEdit ? 'Edit Kontrak Mandays' : 'Tambah Kontrak Mandays')

@section('content')
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="font-size-h4 font-weight-bolder text-dark mb-3">Panduan Mandays</div>
                    <div class="text-muted mb-5">Kontrak mandays menentukan jatah hari support gratis per client. Kelebihan hari akan ditagih sesuai biaya per hari.</div>
                    <div class="d-flex align-items-start mb-4">
                        <span class="symbol symbol-40 mr-3"><span class="symbol-label"><i class="bi bi-buildings text-dark"></i></span></span>
                        <div><div class="font-weight-bolder text-dark">Client</div><div class="text-muted font-size-sm">Pilih client pemilik kontrak. Project bersifat opsional — kosongkan jika berlaku untuk semua project client.</div></div>
                    </div>
                    <div class="d-flex align-items-start mb-4">
                        <span class="symbol symbol-40 mr-3"><span class="symbol-label"><i class="bi bi-calendar-range text-dark"></i></span></span>
                        <div><div class="font-weight-bolder text-dark">Periode</div><div class="text-muted font-size-sm">Tanggal mulai dan berakhirnya kontrak maintenance.</div></div>
                    </div>
                    <div class="d-flex align-items-start">
                        <span class="symbol symbol-40 mr-3"><span class="symbol-label"><i class="bi bi-cash-coin text-dark"></i></span></span>
                        <div><div class="font-weight-bolder text-dark">Biaya</div><div class="text-muted font-size-sm">Free days = hari gratis dalam kontrak. Lebih dari itu dikenakan biaya per hari.</div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">
                            {{ $isEdit ? 'EDIT KONTRAK MANDAYS' : 'TAMBAH KONTRAK MANDAYS' }}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('mandays.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali</a>
                    </div>
                </div>

                <form method="POST" action="{{ $isEdit ? route('mandays.update', $mandays->id) : route('mandays.store') }}">
                    @csrf
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger py-2 mb-4">
                                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label class="font-weight-bold">Client <span class="text-danger">*</span></label>
                                <select name="client_id" class="form-control" required id="client-select">
                                    <option value="">-- Pilih Client --</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" @selected(old('client_id', $mandays->client_id) == $client->id)>
                                            {{ $client->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="font-weight-bold">Project <span class="text-muted font-weight-normal">(opsional)</span></label>
                                <select name="project_id" class="form-control" id="project-select">
                                    <option value="">Semua Project</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" @selected(old('project_id', $mandays->project_id) == $project->id)>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="maintenance_start_date"
                                       value="{{ old('maintenance_start_date', $mandays->maintenance_start_date?->format('Y-m-d')) }}"
                                       class="form-control" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Tanggal Berakhir <span class="text-danger">*</span></label>
                                <input type="date" name="maintenance_expiry_date"
                                       value="{{ old('maintenance_expiry_date', $mandays->maintenance_expiry_date?->format('Y-m-d')) }}"
                                       class="form-control" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Free Days <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="free_days" min="0"
                                           value="{{ old('free_days', $mandays->free_days) }}"
                                           class="form-control" placeholder="0" required>
                                    <div class="input-group-append"><span class="input-group-text">hari</span></div>
                                </div>
                                <small class="text-muted">Jumlah hari support gratis dalam kontrak.</small>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Biaya per Hari <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                    <input type="number" name="cost_per_day" min="0"
                                           value="{{ old('cost_per_day', $mandays->cost_per_day) }}"
                                           class="form-control" placeholder="0" required>
                                </div>
                                <small class="text-muted">Dikenakan untuk setiap hari melebihi free days.</small>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                        <div class="text-muted font-size-sm py-2">
                            Pastikan periode dan biaya kontrak sudah sesuai kesepakatan.
                        </div>
                        <button class="btn btn-dark font-weight-bolder">
                            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kontrak' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
