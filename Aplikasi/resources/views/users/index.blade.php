@extends('layouts.app')

@section('title', 'Manajemen Kontak')

@section('content')
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="text-uppercase small fw-bolder mb-2">CRM</div>
                    <div class="font-size-h2 font-weight-bolder mb-2">Manajemen Kontak</div>
                    <div class="text-white-50">Kelola kontak internal dan client yang terlibat dalam layanan support.</div>
                </div>
                <div class="custom-pill mt-3 mt-lg-0">{{ $users->count() }} Kontak</div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">DAFTAR KONTAK
                    <span class="d-block text-muted pt-2 font-size-sm">{{ $users->count() }} kontak terdaftar</span>
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('users.create') }}" class="btn btn-dark font-weight-bolder btn-sm">
                    <i class="bi bi-person-plus mr-1"></i>Tambah Kontak
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('ticket_success'))
                <div class="alert alert-success py-2 mb-4">{{ session('ticket_success') }}</div>
            @endif
            @if(session('ticket_error'))
                <div class="alert alert-danger py-2 mb-4">{{ session('ticket_error') }}</div>
            @endif

            @if($clientOptions->isNotEmpty())
            <form class="d-flex align-items-center mb-5" style="gap:.75rem">
                <select name="client" class="form-control form-control-solid w-auto" onchange="this.form.submit()">
                    <option value="">Semua Client</option>
                    @foreach($clientOptions as $c)
                        <option value="{{ $c->id }}" @selected($selectedClient == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @if($selectedClient)
                    <a href="{{ route('users.index') }}" class="btn btn-light btn-sm">Reset</a>
                @endif
            </form>
            @endif

            <div class="table-responsive">
                <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                    <thead>
                        <tr class="text-uppercase">
                            <th>Nama Kontak</th>
                            <th>Jabatan</th>
                            <th>Kontak</th>
                            <th>Peran Sistem</th>
                            <th>Client</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="font-weight-bolder">{{ $user->nama }}</div>
                                    <div class="text-muted font-size-sm">{{ $user->userid }}</div>
                                </td>
                                <td>{{ $user->position ?: '-' }}</td>
                                <td>
                                    <div>{{ $user->email }}</div>
                                    @if($user->nohp)
                                        <div class="text-muted font-size-sm">{{ $user->nohp }}</div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $roleColors = [
                                            'A' => 'dark', 'M' => 'primary', 'I' => 'info',
                                            'S' => 'warning', 'C' => 'success', 'P' => 'secondary',
                                        ];
                                        $roleColor = $roleColors[$user->level_user] ?? 'secondary';
                                    @endphp
                                    <span class="badge badge-{{ $roleColor }}">{{ $user->roleLabel() }}</span>
                                </td>
                                <td>{{ $user->client?->name ?: '-' }}</td>
                                <td nowrap class="text-right">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-icon btn-light-primary mr-2" title="Edit kontak" aria-label="Edit kontak">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('users.destroy', $user->id) }}" class="d-inline"
                                          onsubmit="return confirm('Hapus kontak ini?')">
                                        @csrf
                                        <button class="btn btn-sm btn-icon btn-light-danger" title="Hapus kontak" aria-label="Hapus kontak" @disabled($ticketUser->id === $user->id)>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-10">Belum ada kontak terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
