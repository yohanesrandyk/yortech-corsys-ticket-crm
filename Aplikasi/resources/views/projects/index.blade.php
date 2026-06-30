@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body  p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="text-uppercase small fw-bolder mb-2">Master Data</div>
                    <div class="font-size-h2 font-weight-bolder mb-2">Kelola data project</div>
                    <div class="text-white-50">Project menghubungkan client, module, dan ticket ke konteks kerja yang tepat.</div>
                </div>
                <div class="custom-pill mt-3 mt-lg-0">{{ $projects->count() }} Project</div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">LIST PROJECT
                    <span class="d-block text-muted pt-2 font-size-sm">{{ $projects->count() }} data project</span>
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('projects.create') }}" class="btn btn-dark font-weight-bolder btn-sm">
                    <i class="bi bi-plus-lg mr-1"></i>Tambah Project
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                    <thead>
                        <tr class="text-uppercase">
                            <th>Project</th>
                            <th>Client</th>
                            <th>Deskripsi</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                            <tr>
                                <td>
                                    <div class="font-weight-bolder">{{ $project->project_name }}</div>
                                    <div class="text-muted font-size-sm">{{ $project->projectid }}</div>
                                </td>
                                <td>{{ $project->client?->name ?: '-' }}</td>
                                <td>{{ $project->description ?: '-' }}</td>
                                <td nowrap class="text-right">
                                    <a href="{{ route('projects.edit', $project->projectid) }}" class="btn btn-sm btn-icon btn-light-primary mr-2" title="Edit project" aria-label="Edit project">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('projects.destroy', $project->projectid) }}" class="d-inline" onsubmit="return confirm('Hapus project ini?')">
                                        @csrf
                                        <button class="btn btn-sm btn-icon btn-light-danger" title="Hapus project" aria-label="Hapus project">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-10">Belum ada data project.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
