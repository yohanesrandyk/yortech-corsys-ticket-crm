@extends('layouts.app')

@section('title', 'Retention Dashboard')

@section('content')
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="text-uppercase small fw-bolder mb-2">CRM</div>
                    <div class="font-size-h2 font-weight-bolder mb-2">Retention Dashboard</div>
                    <div class="text-white-50">Pantau kesehatan client dan risiko churn secara proaktif.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="row">
        <div class="col-md-4">
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="text-muted font-size-sm font-weight-bolder text-uppercase mb-2">Client Berisiko</div>
                    <div class="font-size-h1 font-weight-bolder {{ $atRiskCount > 0 ? 'text-danger' : 'text-success' }} mb-2">
                        {{ $atRiskCount }}
                    </div>
                    <div class="text-muted">dari {{ $totalClients }} client terdaftar</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="text-muted font-size-sm font-weight-bolder text-uppercase mb-2">Kontrak Hampir Expired</div>
                    <div class="font-size-h1 font-weight-bolder {{ $expiringContracts->count() > 0 ? 'text-warning' : 'text-success' }} mb-2">
                        {{ $expiringContracts->count() }}
                    </div>
                    <div class="text-muted">dalam 30 hari ke depan</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="text-muted font-size-sm font-weight-bolder text-uppercase mb-2">Avg Rating Bulan Ini</div>
                    <div class="font-size-h1 font-weight-bolder {{ ($avgRatingThisMonth ?? 0) >= 4 ? 'text-success' : (($avgRatingThisMonth ?? 0) >= 3 ? 'text-warning' : 'text-danger') }} mb-2">
                        {{ $avgRatingThisMonth ? number_format($avgRatingThisMonth, 1).'/5' : '-' }}
                    </div>
                    <div class="text-muted">semua client bulan ini</div>
                </div>
            </div>
        </div>
    </div>

    {{-- At-risk clients --}}
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">
                    <i class="bi bi-exclamation-triangle-fill text-danger mr-2"></i>Client Berisiko Churn
                    <span class="d-block text-muted pt-2 font-size-sm">Health score di bawah 40 — perlu tindak lanjut segera</span>
                </h3>
            </div>
        </div>
        <div class="card-body">
            @if($atRisk->isEmpty())
                <div class="text-center text-success py-6">
                    <i class="bi bi-check-circle font-size-h1 d-block mb-3"></i>
                    Semua client dalam kondisi baik.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                        <thead>
                            <tr class="text-uppercase">
                                <th>Client</th>
                                <th class="text-center">Health Score</th>
                                <th class="text-center">Avg Rating</th>
                                <th>Ticket Terakhir</th>
                                <th>Total Ticket</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($atRisk as $c)
                                <tr>
                                    <td class="font-weight-bolder">{{ $c->name }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-danger">{{ $c->health_score }}/100</span>
                                    </td>
                                    <td class="text-center">
                                        @if($c->avg_rating)
                                            <span class="font-weight-bolder {{ $c->avg_rating >= 4 ? 'text-success' : ($c->avg_rating >= 3 ? 'text-warning' : 'text-danger') }}">
                                                {{ number_format($c->avg_rating, 1) }}/5
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $c->last_ticket_at ? \Carbon\Carbon::parse($c->last_ticket_at)->diffForHumans() : 'Belum ada' }}
                                    </td>
                                    <td>{{ $c->tickets_count }}</td>
                                    <td class="text-right">
                                        <a href="{{ route('clients.show', $c->id) }}" class="btn btn-sm btn-light-primary">Lihat Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Watch list --}}
    @if($watchList->isNotEmpty())
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">
                    <i class="bi bi-eye text-warning mr-2"></i>Perlu Perhatian
                    <span class="d-block text-muted pt-2 font-size-sm">Health score 40–69 — pantau perkembangannya</span>
                </h3>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-separate table-head-custom table-vertical-center">
                    <thead>
                        <tr class="text-uppercase">
                            <th>Client</th>
                            <th class="text-center">Health Score</th>
                            <th class="text-center">Avg Rating</th>
                            <th>Ticket Terakhir</th>
                            <th>Total Ticket</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($watchList as $c)
                            <tr>
                                <td class="font-weight-bolder">{{ $c->name }}</td>
                                <td class="text-center">
                                    <span class="badge badge-warning text-dark">{{ $c->health_score }}/100</span>
                                </td>
                                <td class="text-center">
                                    @if($c->avg_rating)
                                        <span class="font-weight-bolder {{ $c->avg_rating >= 4 ? 'text-success' : ($c->avg_rating >= 3 ? 'text-warning' : 'text-danger') }}">
                                            {{ number_format($c->avg_rating, 1) }}/5
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $c->last_ticket_at ? \Carbon\Carbon::parse($c->last_ticket_at)->diffForHumans() : 'Belum ada' }}
                                </td>
                                <td>{{ $c->tickets_count }}</td>
                                <td class="text-right">
                                    <a href="{{ route('clients.show', $c->id) }}" class="btn btn-sm btn-light-warning">Lihat Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- Expiring contracts --}}
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">
                    <i class="bi bi-calendar-x text-warning mr-2"></i>Kontrak Hampir Berakhir
                    <span class="d-block text-muted pt-2 font-size-sm">Mandays maintenance yang expired dalam 30 hari ke depan</span>
                </h3>
            </div>
        </div>
        <div class="card-body">
            @if($expiringContracts->isEmpty())
                <div class="text-center text-success py-6">
                    <i class="bi bi-check-circle font-size-h1 d-block mb-3"></i>
                    Tidak ada kontrak yang akan berakhir dalam 30 hari.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-separate table-head-custom table-vertical-center">
                        <thead>
                            <tr class="text-uppercase">
                                <th>Client</th>
                                <th>Project</th>
                                <th class="text-center">Free Days</th>
                                <th>Tanggal Berakhir</th>
                                <th class="text-center">Sisa Hari</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expiringContracts as $contract)
                                @php $daysLeft = now()->diffInDays($contract->maintenance_expiry_date, false); @endphp
                                <tr>
                                    <td class="font-weight-bolder">{{ $contract->client?->name ?? '-' }}</td>
                                    <td>{{ $contract->project?->name ?? 'Semua Project' }}</td>
                                    <td class="text-center">{{ $contract->free_days }} hari</td>
                                    <td>{{ $contract->maintenance_expiry_date->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $daysLeft <= 7 ? 'badge-danger' : 'badge-warning text-dark' }}">
                                            {{ $daysLeft }} hari lagi
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('mandays.edit', $contract->id) }}" class="btn btn-sm btn-light-warning">Perpanjang</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
