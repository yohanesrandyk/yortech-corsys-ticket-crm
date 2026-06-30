@extends('layouts.app')

@section('title', 'Kontrak Mandays')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">Kontrak Mandays Support</h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('mandays.create') }}" class="btn btn-dark font-weight-bolder btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Kontrak
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('ticket_success'))
                <div class="alert alert-success py-2 mb-4">{{ session('ticket_success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 js-metronic-datatable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Client</th>
                            <th>Project</th>
                            <th class="text-end">Free Days</th>
                            <th class="text-end">Biaya / Hari</th>
                            <th>Periode Maintenance</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mandays as $item)
                            @php
                                $expired     = $item->maintenance_expiry_date->isPast();
                                $expiringSoon = ! $expired && $item->maintenance_expiry_date->diffInDays(now()) <= 30;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <a href="{{ route('clients.show', $item->client_id) }}" class="font-weight-bolder text-dark text-decoration-none">
                                        {{ $item->client?->name ?? '-' }}
                                    </a>
                                </td>
                                <td>{!! $item->project?->name ?? '<span class="text-muted font-size-sm">Semua Project</span>' !!}</td>
                                <td class="text-end">{{ number_format($item->free_days) }} hari</td>
                                <td class="text-end">Rp {{ number_format($item->cost_per_day, 0, ',', '.') }}</td>
                                <td>
                                    {{ $item->maintenance_start_date->format('d M Y') }}
                                    &ndash;
                                    {{ $item->maintenance_expiry_date->format('d M Y') }}
                                </td>
                                <td>
                                    @if($expired)
                                        <span class="badge bg-secondary">Expired</span>
                                    @elseif($expiringSoon)
                                        <span class="badge bg-warning text-dark">Segera Berakhir</span>
                                    @else
                                        <span class="badge bg-success">Aktif</span>
                                    @endif
                                </td>
                                <td nowrap class="text-end">
                                    <a href="{{ route('mandays.edit', $item->id) }}" class="btn btn-sm btn-icon btn-light-primary" title="Edit kontrak" aria-label="Edit kontrak">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('mandays.destroy', $item->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus kontrak ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus kontrak" aria-label="Hapus kontrak">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    Belum ada kontrak mandays. <a href="{{ route('mandays.create') }}">Tambah sekarang</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
