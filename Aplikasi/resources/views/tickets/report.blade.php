@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">LAPORAN TICKET
                    <span class="d-block text-muted pt-2 font-size-sm">Berdasarkan rentang waktu dan status</span>
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('tickets.report.export', array_merge(['dari' => $dari, 'sampai' => $sampai, 'format' => 'excel'], $filters)) }}"
                   class="btn btn-light-success btn-sm mr-3">
                    <i class="bi bi-file-earmark-excel mr-1"></i>Export Excel
                </a>
                <a href="{{ route('tickets.report.export', array_merge(['dari' => $dari, 'sampai' => $sampai, 'format' => 'pdf'], $filters)) }}"
                   class="btn btn-light-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf mr-1"></i>Export PDF
                </a>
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
                            <option value="{{ $project->projectid }}" @selected(($filters['project'] ?? '') == $project->projectid)>{{ $project->project_name }}</option>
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
            <div class="table-responsive">
                <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                    <thead>
                        <tr class="text-uppercase">
                            <th>#</th>
                            <th>Ticket ID</th>
                            <th>Client</th>
                            <th>Project</th>
                            <th>Subject</th>
                            <th>Creator</th>
                            <th>Handler</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="font-weight-bolder">{{ $ticket->ticketid }}</td>
                                <td>{{ $ticket->client_name ?: '-' }}</td>
                                <td>{{ $ticket->project_name ?: '-' }}</td>
                                <td>{{ $ticket->subjek }}</td>
                                <td>{{ $ticket->usercreated ?: '-' }}</td>
                                <td>{{ $ticket->nama ?: '-' }}</td>
                                <td>{{ \App\Models\Flow::labelForState(\App\Models\Flow::stateFrom($ticket->flow_action_key ?? null)) }}</td>
                                <td>{{ $ticket->created_at ? \Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-8">Belum ada data report.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
