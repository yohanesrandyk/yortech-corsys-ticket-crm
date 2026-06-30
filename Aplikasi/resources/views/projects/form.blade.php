@extends('layouts.app')

@section('title', $isEdit ? 'Edit Project' : 'Tambah Project')

@section('content')
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="font-size-h4 font-weight-bolder text-dark mb-3">Panduan Project</div>
                    <div class="text-muted mb-5">
                        Master project dipakai untuk menghubungkan client, module, dan ticket ke konteks kerja yang tepat.
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <span class="symbol symbol-40  mr-3">
                            <span class="symbol-label"><i class="bi bi-buildings text-dark"></i></span>
                        </span>
                        <div>
                            <div class="font-weight-bolder text-dark">Client</div>
                            <div class="text-muted font-size-sm">Pilih client pemilik project.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <span class="symbol symbol-40  mr-3">
                            <span class="symbol-label"><i class="bi bi-card-text text-dark"></i></span>
                        </span>
                        <div>
                            <div class="font-weight-bolder text-dark">Deskripsi</div>
                            <div class="text-muted font-size-sm">Tambahkan konteks singkat tentang cakupan project.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">{{ $isEdit ? 'EDIT PROJECT' : 'TAMBAH PROJECT' }}</h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('projects.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali</a>
                    </div>
                </div>
                <form method="POST" action="{{ $isEdit ? route('projects.update', $project->projectid) : route('projects.store') }}">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Project</label>
                            <input type="text" name="project_name" value="{{ old('project_name', $project->project_name) }}" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Client</label>
                            <select name="clientid" class="form-control" required>
                                <option value="">Pilih client</option>
                                @foreach($clientOptions as $client)
                                    <option value="{{ $client->id }}" @selected(old('clientid', $project->clientid) == $client->id)>{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="5">{{ old('description', $project->description) }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                        <div class="text-muted font-size-sm py-2">Pastikan relasi client dan nama project sudah sesuai.</div>
                        <button class="btn btn-dark font-weight-bolder">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Project' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
