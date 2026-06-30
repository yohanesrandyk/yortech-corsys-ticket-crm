@extends('layouts.app')

@section('title', 'Client CRM')

@section('content')
    @php use App\Models\Flow; @endphp
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="text-uppercase small fw-bolder mb-2">Client CRM</div>
                    <div class="font-size-h2 font-weight-bolder mb-2">{{ $client->name }}</div>
                    <div class="text-white-50">{{ $client->address }}{{ $client->area ? ' - '.$client->area : '' }}</div>
                </div>
                <div class="d-flex flex-wrap mt-3 mt-lg-0">
                    <div class="custom-pill mr-2 mb-2">{{ $client->projects_count }} Project</div>
                    <div class="custom-pill mr-2 mb-2">{{ $client->users_count }} User</div>
                    <div class="custom-pill mb-2">{{ $client->tickets_count }} Ticket</div>
                </div>
            </div>
            <div class="d-flex flex-wrap mt-5">
                <a href="{{ route('tickets.create', ['client' => $client->id]) }}" class="btn btn-secondary font-weight-bolder mr-3 mb-3">Buat Ticket</a>
                <a href="{{ route('tickets.index', ['client' => $client->id]) }}" class="btn btn-light-primary font-weight-bolder mr-3 mb-3">Lihat Semua Ticket</a>
                <a href="{{ route('tickets.index', ['client' => $client->id, 'status' => 'on_handle']) }}" class="btn btn-light-warning font-weight-bolder mr-3 mb-3">Ticket Berjalan</a>
                <a href="{{ route('tickets.report', ['client' => $client->id]) }}" class="btn btn-light-info font-weight-bolder mb-3">Report Client</a>
            </div>
        </div>
    </div>

    <div class="row">
        @foreach($statusCards as $statusCard)
            <div class="col-md-6 col-xl">
                <a href="{{ route('tickets.index', ['client' => $client->id, 'status' => $statusCard['id']]) }}" class="text-decoration-none">
                    <div class="card card-custom gutter-b">
                        <div class="card-body">
                            <div class="font-size-sm font-weight-bolder text-dark text-uppercase mb-2">Ticket Status</div>
                            <div class="font-size-h2 font-weight-bolder text-dark mb-2">{{ $statusCard['total'] }}</div>
                            <div class="text-muted">{{ $statusCard['label'] }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">Profil Client</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-5">
                        <div class="text-muted font-size-sm mb-1">Email utama</div>
                        <div class="font-weight-bolder">{{ $client->email ?: '-' }}</div>
                    </div>
                    <div class="mb-5">
                        <div class="text-muted font-size-sm mb-1">Telepon</div>
                        <div class="font-weight-bolder">{{ $client->phn ?: '-' }}</div>
                    </div>
                    <div class="mb-5">
                        <div class="text-muted font-size-sm mb-1">Website</div>
                        <div class="font-weight-bolder">{{ $client->website ?: '-' }}</div>
                    </div>
                    <div class="mb-0">
                        <div class="text-muted font-size-sm mb-1">Tanggal MOU</div>
                        <div class="font-weight-bolder">{{ $client->mou_date ? \Carbon\Carbon::parse($client->mou_date)->format('d/m/Y') : '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">Ringkasan Support</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted">Ticket terbuka</span>
                        <span class="font-size-h4 font-weight-bolder text-danger">{{ $openTicketsCount }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted">Ticket selesai</span>
                        <span class="font-size-h4 font-weight-bolder text-success">{{ max($client->tickets_count - $openTicketsCount, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">PIC / User client</span>
                        <span class="font-size-h4 font-weight-bolder text-primary">{{ $contactUsers->count() }}</span>
                    </div>
                </div>
            </div>

            <div class="card card-custom gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">CRM Metrics</h3>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Health Score --}}
                    @php
                        [$hsColor, $hsLabel, $hsText] = match(true) {
                            $healthScore >= 70 => ['success', 'Sehat',            'Client aktif dan puas dengan layanan.'],
                            $healthScore >= 40 => ['warning', 'Perlu Perhatian',  'Perlu tindak lanjut untuk menjaga kepuasan.'],
                            default            => ['danger',  'Berisiko',         'Client berisiko churn, segera tindak lanjuti.'],
                        };
                    @endphp
                    <div class="mb-5 p-4 rounded border-left-{{ $hsColor }}" style="border-left: 4px solid; background: #fafafa;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="font-weight-bolder text-dark font-size-sm">Health Score</span>
                            <span class="badge badge-{{ $hsColor }} font-size-sm">{{ $hsLabel }}</span>
                        </div>
                        <div class="font-size-h2 font-weight-bolder text-{{ $hsColor }} mb-2">{{ $healthScore }}<span class="font-size-sm text-muted">/100</span></div>
                        <div class="progress mb-2" style="height:6px">
                            <div class="progress-bar bg-{{ $hsColor }}" style="width:{{ $healthScore }}%"></div>
                        </div>
                        <div class="text-muted font-size-xs">{{ $hsText }}</div>
                    </div>

                    {{-- Satisfaction score --}}
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted font-size-sm">Rata-rata Kepuasan</span>
                            @php $avg = $crmStats->avg_rating ?? 0; @endphp
                            <span class="font-weight-bolder {{ $avg >= 4 ? 'text-success' : ($avg >= 3 ? 'text-warning' : 'text-danger') }}">
                                {{ $avg ? number_format($avg, 1).'/5' : 'Belum ada' }}
                            </span>
                        </div>
                        @if($avg)
                            <div class="progress" style="height:6px">
                                <div class="progress-bar {{ $avg >= 4 ? 'bg-success' : ($avg >= 3 ? 'bg-warning' : 'bg-danger') }}"
                                     style="width:{{ ($avg / 5) * 100 }}%"></div>
                            </div>
                            <div class="text-muted font-size-xs mt-1">dari {{ $crmStats->total_rated ?? 0 }} ticket dinilai</div>
                        @endif
                    </div>

                    {{-- Avg resolution time --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted">Rata-rata Resolusi</span>
                        <span class="font-weight-bolder">
                            {{ $crmStats->avg_resolution_days ? $crmStats->avg_resolution_days.' hari' : '-' }}
                        </span>
                    </div>

                    {{-- Ticket volume trend --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Ticket bulan ini</span>
                        <span class="font-weight-bolder">{{ $crmStats->tickets_this_month ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Ticket bulan lalu</span>
                        @php
                            $thisMonth = $crmStats->tickets_this_month ?? 0;
                            $lastMonth = $crmStats->tickets_last_month ?? 0;
                            $diff = $thisMonth - $lastMonth;
                        @endphp
                        <span class="font-weight-bolder">
                            {{ $lastMonth }}
                            @if($lastMonth > 0)
                                <span class="badge ms-1 {{ $diff > 0 ? 'bg-danger' : ($diff < 0 ? 'bg-success' : 'bg-secondary') }}">
                                    {{ $diff > 0 ? '+' : '' }}{{ $diff }}
                                </span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">PIC Client
                            <span class="d-block text-muted pt-2 font-size-sm">Diambil dari user yang terhubung ke client ini</span>
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('users.index') }}" class="btn btn-light-primary btn-sm font-weight-bolder">Kelola User</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-separate table-head-custom table-vertical-center">
                            <thead>
                                <tr class="text-uppercase">
                                    <th>Nama</th><th>Role</th><th>Kontak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($contactUsers as $user)
                                    <tr>
                                        <td>
                                            <div class="font-weight-bolder">{{ $user->nama }}</div>
                                            <div class="text-muted font-size-sm">{{ $user->userid }}</div>
                                        </td>
                                        <td>{{ $user->roleLabel() }}</td>
                                        <td>
                                            <div>{{ $user->email ?: '-' }}</div>
                                            <div class="text-muted font-size-sm">{{ $user->nohp ?: '-' }}</div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-8">Belum ada PIC client yang terhubung.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">Project Client</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-separate table-head-custom table-vertical-center">
                            <thead>
                                <tr class="text-uppercase">
                                    <th>Project</th><th>Owner</th><th>Ticket</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($relatedProjects as $project)
                                    <tr>
                                        <td>
                                            <div class="font-weight-bolder">{{ $project->name }}</div>
                                            <div class="text-muted font-size-sm">{{ $project->code ?: 'Tanpa kode' }}</div>
                                        </td>
                                        <td>{{ $project->owner?->nama ?: '-' }}</td>
                                        <td>{{ $project->tickets_count }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-8">Belum ada project untuk client ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">Ticket Terbaru</h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('tickets.index') }}" class="btn btn-light-dark btn-sm font-weight-bolder">Buka Ticketing</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-separate table-head-custom table-vertical-center">
                            <thead>
                                <tr class="text-uppercase">
                                    <th>Ticket</th><th>Project</th><th>Status</th><th>Handler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTickets as $ticket)
                                    <tr>
                                        <td>
                                            <div class="font-weight-bolder">
                                                <a href="{{ route('tickets.show', $ticket->id) }}" class="text-dark">{{ $ticket->ticketid ?: '#'.$ticket->id }}</a>
                                            </div>
                                            <div class="text-muted font-size-sm">{{ $ticket->subjek }}</div>
                                        </td>
                                        <td>{{ $ticket->project?->name ?: '-' }}</td>
                                        <td>{{ $ticket->stateLabel() }}</td>
                                        <td>{{ $ticket->handler?->nama ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-8">Belum ada ticket untuk client ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                    <div class="text-muted font-size-sm py-2">Halaman ini menjadikan master client sebagai CRM ringkas untuk kebutuhan support.</div>
                    <div class="d-flex flex-wrap">
                        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-dark font-weight-bolder mr-3">Edit Client</a>
                        <a href="{{ route('users.create') }}" class="btn btn-light-primary font-weight-bolder">Tambah PIC</a>
                    </div>
                </div>
            </div>

            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">Activity Timeline</h3>
                    </div>
                </div>
                <div class="card-body">
                    @forelse($activity as $item)
                        <div class="d-flex align-items-start mb-4">
                            <div class="mr-5">
                                @php
                                    $icon = match($item->action_key) {
                                        'assign_ticket', 'claim_ticket' => 'bi-person-check text-info',
                                        'mark_done'                     => 'bi-check-circle text-primary',
                                        'close_ticket', 'rate_ticket'   => 'bi-archive text-success',
                                        'update_mandays'                => 'bi-clock-history text-warning',
                                        default                         => 'bi-plus-circle text-secondary',
                                    };
                                @endphp
                                <i class="bi {{ $icon }} fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <a href="{{ route('tickets.show', $item->ticketid) }}" class="fw-semibold text-decoration-none text-dark">
                                            {{ $item->ticketid }}
                                        </a>
                                        <span class="text-muted ms-1 font-size-sm">{{ $item->actor_name ?? 'System' }}</span>
                                    </div>
                                    <small class="text-muted text-nowrap ms-3">
                                        {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                                    </small>
                                </div>
                                <div class="text-muted font-size-sm mt-1">{{ $item->description }}</div>
                            </div>
                        </div>
                        @if(! $loop->last)
                            <hr class="my-3">
                        @endif
                    @empty
                        <div class="text-center text-muted py-4">Belum ada aktivitas untuk client ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
