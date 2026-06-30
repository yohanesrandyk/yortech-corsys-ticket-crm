@extends('layouts.app')

@section('title', 'SLA Breach Report')

@section('styles')
    @parent
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .sla-print-area,
            .sla-print-area * {
                visibility: visible;
            }

            .sla-print-area {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .sla-print-hide {
                display: none !important;
            }

            .sla-print-area .card {
                border: 0 !important;
                box-shadow: none !important;
            }

            .sla-print-area .table-responsive {
                overflow: visible !important;
            }
        }
    </style>
@endsection

@section('content')
    <div class="sla-print-area">
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label font-weight-bolder text-dark">LAPORAN SLA BREACH
                        <span class="d-block text-muted pt-2 font-size-sm">Daftar ticket yang melewati target SLA pada periode yang dipilih</span>
                    </h3>
                </div>
                <div class="card-toolbar sla-print-hide">
                    <button type="button" class="btn btn-light-primary btn-sm" onclick="window.print()">
                        <i class="bi bi-printer mr-1"></i>Print
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-6 col-lg-2">
                        <input type="date" name="dari" value="{{ $dari }}" class="form-control">
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
                    </div>
                    @if($ticketUser->hasPermission(\App\Models\User::PERMISSION_CLIENT_VIEW_ALL))
                    <div class="col-md-6 col-lg-2">
                        <select name="client" class="form-control">
                            <option value="">Semua Client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" @selected(($filters['client'] ?? '') == $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-md-6 col-lg-2">
                        <select name="project" class="form-control">
                            <option value="">Semua Project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->code }}" @selected(($filters['project'] ?? '') == $project->code)>{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            @foreach($statuses as $statusId => $statusLabel)
                                <option value="{{ $statusId }}" @selected(($filters['status'] ?? '') !== null && (string) ($filters['status'] ?? '') === (string) $statusId)>{{ $statusLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <button class="btn btn-dark w-100 font-weight-bolder">Tampilkan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label font-weight-bolder text-dark">HASIL LAPORAN</h3>
                </div>
            </div>
            <div class="card-body">
                @if($breached->isNotEmpty())
                    <div class="alert alert-warning py-2 mb-3">
                        <strong>{{ $breached->count() }}</strong> ticket melewati target SLA pada periode yang dipilih.
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                        <thead>
                            <tr class="text-uppercase">
                                <th>#</th>
                                <th>Ticket ID</th>
                                <th>Client</th>
                                <th>Project</th>
                                <th>Subjek</th>
                                <th>Jenis</th>
                                <th>Target SLA</th>
                                <th>Deadline SLA</th>
                                <th>Status</th>
                                <th class="text-end">Keterlambatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($breached as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="font-weight-bolder">
                                        <a href="{{ route('tickets.show', $item->ticketid) }}" class="text-dark text-hover-primary">
                                            {{ $item->ticketid }}
                                        </a>
                                    </td>
                                    <td>{{ $item->client_name }}</td>
                                    <td>{{ $item->project_name }}</td>
                                    <td>{{ $item->subjek }}</td>
                                    <td><span class="label label-secondary label-inline font-weight-bolder">{{ $item->type_name ?? '-' }}</span></td>
                                    <td>{{ $item->sla_days }} hari</td>
                                    <td>{{ $item->sla_deadline ? \Carbon\Carbon::parse($item->sla_deadline)->format('d M Y') : '-' }}</td>
                                    <td>
                                        @php
                                            $state = \App\Models\Flow::stateFrom($item->flow_action_key ?? null);
                                            $badge = \App\Models\Flow::badgeForState($state);
                                            $label = \App\Models\Flow::labelForState($state);
                                        @endphp
                                        <span class="badge text-bg-{{ $badge }}">{{ $label }}</span>
                                    </td>
                                    <td class="text-end">
                                        <span class="label label-light-danger label-inline font-weight-bolder">+{{ $item->days_late }} hari</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-8">
                                        Tidak ada ticket yang melewati SLA pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
