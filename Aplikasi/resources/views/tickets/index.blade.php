@extends('layouts.app')

@section('title', 'Tickets')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">FILTER TICKET</h3>
            </div>
            <div class="card-toolbar">
                @if($ticketUser->hasPermission(\App\Models\User::PERMISSION_TICKET_CREATE))
                    <a href="{{ route('tickets.create', array_filter(['client' => $filters['client'] ?? null, 'project' => $filters['project'] ?? null])) }}" class="btn btn-dark font-weight-bolder btn-sm">
                        <i class="bi bi-plus-lg mr-1"></i>Tambah Ticket
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body">
            <form class="row g-3">
                @if(! $ticketUser->hasAnyRole([\App\Models\User::ROLE_CLIENT, \App\Models\User::ROLE_SUPER_CLIENT]))
                    <div class="col-md-6 col-xl-2">
                        <select name="client" class="form-control">
                            <option value="">Semua Client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" @selected(($filters['client'] ?? '') == $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-6 col-xl-2">
                    <select name="project" class="form-control">
                        <option value="">Semua Project</option>
                        @foreach($projectOptions as $project)
                            <option value="{{ $project->projectid }}" @selected(($filters['project'] ?? '') == $project->projectid)>{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-2">
                    <input type="text" name="subjek" value="{{ $filters['subjek'] ?? '' }}" class="form-control" placeholder="Cari subject">
                </div>
                <div class="col-md-6 col-xl-2">
                    <select name="modul" class="form-control">
                        <option value="">Semua Modul</option>
                        @foreach($modules as $module)
                            <option value="{{ $module->modulid }}" @selected(($filters['modul'] ?? '') == $module->modulid)>{{ $module->modul_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-2">
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $statusId => $statusLabel)
                            <option value="{{ $statusId }}" @selected(($filters['status'] ?? '') !== null && (string) ($filters['status'] ?? '') === (string) $statusId)>{{ $statusLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-2">
                    <button class="btn btn-dark w-100 font-weight-bolder">Filter</button>
                </div>
                <div class="col-xl-12">
                    @if(collect($filters)->filter(fn ($value) => filled($value) || $value === '0')->isNotEmpty())
                        <a href="{{ route('tickets.index') }}" class="btn btn-light btn-sm">Reset Filter</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('tickets.index', ['status' => 0]) }}" class="text-decoration-none">
                <div class="card card-custom bg-light-danger gutter-b">
                    <div class="card-body d-flex align-items-center py-5">
                        <div class="symbol symbol-50 symbol-light-danger mr-5 flex-shrink-0">
                            <span class="symbol-label"><i class="bi bi-exclamation-circle text-danger icon-lg"></i></span>
                        </div>
                        <div>
                            <div class="font-size-sm font-weight-bolder text-danger text-uppercase mb-1">Assignment Queue</div>
                            <div class="font-size-h4 font-weight-bolder text-dark">Open</div>
                            <div class="text-muted font-size-sm">Ticket baru yang belum ditugaskan.</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('tickets.index', ['status' => 2]) }}" class="text-decoration-none">
                <div class="card card-custom bg-light-info gutter-b">
                    <div class="card-body d-flex align-items-center py-5">
                        <div class="symbol symbol-50 symbol-light-info mr-5 flex-shrink-0">
                            <span class="symbol-label"><i class="bi bi-clock text-info icon-lg"></i></span>
                        </div>
                        <div>
                            <div class="font-size-sm font-weight-bolder text-info text-uppercase mb-1">Active Work</div>
                            <div class="font-size-h4 font-weight-bolder text-dark">On Handle</div>
                            <div class="text-muted font-size-sm">Ticket yang sedang dikerjakan handler.</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('tickets.index', ['status' => 4]) }}" class="text-decoration-none">
                <div class="card card-custom bg-light-primary gutter-b">
                    <div class="card-body d-flex align-items-center py-5">
                        <div class="symbol symbol-50 symbol-light-primary mr-5 flex-shrink-0">
                            <span class="symbol-label"><i class="bi bi-check-circle text-primary icon-lg"></i></span>
                        </div>
                        <div>
                            <div class="font-size-sm font-weight-bolder text-primary text-uppercase mb-1">Waiting Client</div>
                            <div class="font-size-h4 font-weight-bolder text-dark">Done IT</div>
                            <div class="text-muted font-size-sm">Menunggu konfirmasi client.</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('tickets.index', ['status' => 7]) }}" class="text-decoration-none">
                <div class="card card-custom bg-light-warning gutter-b">
                    <div class="card-body d-flex align-items-center py-5">
                        <div class="symbol symbol-50 symbol-light-warning mr-5 flex-shrink-0">
                            <span class="symbol-label"><i class="bi bi-arrow-counterclockwise text-warning icon-lg"></i></span>
                        </div>
                        <div>
                            <div class="font-size-sm font-weight-bolder text-warning text-uppercase mb-1">Escalation</div>
                            <div class="font-size-h4 font-weight-bolder text-dark">Re-handle</div>
                            <div class="text-muted font-size-sm">Ticket perlu ditangani ulang.</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">LIST TICKET SUPPORT</h3>
            </div>
            <div class="card-toolbar">
                <span class="text-muted font-size-sm">{{ $tickets->count() }} data</span>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                    <thead>
                        <tr class="text-uppercase">
                            <th>#</th>
                            <th>Ticket</th>
                            <th>Subject</th>
                            <th>Issuer</th>
                            @if(! $ticketUser->hasAnyRole([\App\Models\User::ROLE_CLIENT, \App\Models\User::ROLE_SUPER_CLIENT]))
                                <th>Client</th>
                            @endif
                            <th>Handler</th>
                            <th>Status</th>
                            <!-- <th>Penilaian</th> -->
                            @if($ticketUser->hasAnyRole([\App\Models\User::ROLE_CLIENT, \App\Models\User::ROLE_SUPER_CLIENT]))
                                <th>Rating</th>
                            @endif
                            <th>Opened</th>
                            <th>Closed</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                            @php
                                $ticketState = \App\Models\Flow::stateFrom($ticket->currentFlow?->action_key ?? null);
                                $statusMeta = [
                                    'label' => \App\Models\Flow::labelForState($ticketState),
                                    'class' => \App\Models\Flow::badgeForState($ticketState),
                                ];
                                $approvalMeta = ($ticket->rate ?? 0) > 0
                                    ? ['label' => 'Sudah Dinilai', 'class' => 'success']
                                    : ['label' => 'Belum Dinilai', 'class' => 'warning'];
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="font-weight-bolder">{{ $ticket->ticketid }}</div>
                                    <div class="text-muted font-size-sm">{{ $ticket->project_name ?: 'No project' }}</div>
                                </td>
                                <td>
                                    <div class="font-weight-bolder">{{ $ticket->subjek }}</div>
                                    <div class="text-muted font-size-sm">{{ \Illuminate\Support\Str::limit($ticket->keterangan ?: 'Tidak ada deskripsi tambahan.', 70) }}</div>
                                </td>
                                <td>{{ $ticket->creator_name ?: '-' }}</td>
                                @if(! $ticketUser->hasAnyRole([\App\Models\User::ROLE_CLIENT, \App\Models\User::ROLE_SUPER_CLIENT]))
                                    <td>{{ $ticket->client_name ?: '-' }}</td>
                                @endif
                                <td>{{ $ticket->handler_name ?: 'Not assigned' }}</td>
                                <td nowrap><span class="label label-light-{{ $statusMeta['class'] }} label-inline font-weight-bolder">{{ $statusMeta['label'] }}</span></td>
                                <!-- <td nowrap><span class="label label-light-{{ $approvalMeta['class'] }} label-inline font-weight-bolder">{{ $approvalMeta['label'] }}</span></td> -->
                                @if($ticketUser->hasAnyRole([\App\Models\User::ROLE_CLIENT, \App\Models\User::ROLE_SUPER_CLIENT]))
                                    <td>{{ ($ticket->rate ?? 0) > 0 ? $ticket->rate.' / 5' : 'Not Rated' }}</td>
                                @endif
                                <td>{{ optional($ticket->created_at)->format('d/m/Y') ?: '-' }}</td>
                                <td>{{ $ticket->date_closed && (int) $ticket->date_closed ? \Carbon\Carbon::parse($ticket->date_closed)->format('d/m/Y') : '-' }}</td>
                                <td nowrap class="text-right">
                                    <a href="{{ route('tickets.show', $ticket->ticketid) }}" class="btn btn-sm btn-icon btn-light-primary" title="Buka detail ticket" aria-label="Buka detail ticket">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $ticketUser->hasAnyRole([\App\Models\User::ROLE_CLIENT, \App\Models\User::ROLE_SUPER_CLIENT]) ? 11 : 12 }}" class="text-center text-muted py-10">Belum ada ticket yang cocok dengan filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
