@extends('layouts.app')

@section('title', $ticket->ticketid)

@section('content')
    @php
        $statusMeta = ['label' => $ticket->stateLabel(), 'class' => $ticket->stateBadgeClass()];
        $isAdmin = $ticketUser->hasAnyRole([\App\Models\User::ROLE_ADMIN]);
    @endphp

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h2 class="card-label font-weight-bolder text-dark">
                    <i class="bi bi-life-preserver mr-2"></i>DETAIL TICKET
                </h2>
            </div>
            <div class="card-toolbar">
                <span class="badge text-bg-{{ $statusMeta['class'] }} mr-2 px-3 py-2">{{ $statusMeta['label'] }}</span>
                <a href="{{ route('tickets.index') }}" class="btn btn-light btn-sm font-weight-bolder ml-2">Kembali</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <div>
                            <h3 class="card-label font-weight-bolder text-dark">{{ $ticket->ticketid }} - {{ $ticket->subjek }}</h3>
                            <span class="d-block text-muted pt-2 font-size-sm">{{ $ticket->project?->project_name ?: 'Tanpa project' }}</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-5">
                        <div class="col-md-6">
                            <div class="bg-body-tertiary border rounded-4 p-4 h-100">
                                <div class="text-muted font-size-sm text-uppercase font-weight-bolder mb-2">Client</div>
                                <div class="font-weight-bolder text-dark">{{ $ticket->project?->client?->name ?: '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-body-tertiary border rounded-4 p-4 h-100">
                                <div class="text-muted font-size-sm text-uppercase font-weight-bolder mb-2">Modul</div>
                                <div class="font-weight-bolder text-dark">{{ $ticket->module?->modul_name ?: '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-body-tertiary border rounded-4 p-4 h-100">
                                <div class="text-muted font-size-sm text-uppercase font-weight-bolder mb-2">Dibuat Oleh</div>
                                <div class="font-weight-bolder text-dark">{{ $ticket->creator?->nama ?: '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-body-tertiary border rounded-4 p-4 h-100">
                                <div class="text-muted font-size-sm text-uppercase font-weight-bolder mb-2">Handler</div>
                                <div class="font-weight-bolder text-dark">{{ $ticket->handler?->nama ?: '-' }}</div>
                                @if($ticket->checker?->nama)
                                    <div class="text-muted font-size-sm mt-1">Reviewer: {{ $ticket->checker->nama }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="font-weight-bolder text-dark mb-3">DESKRIPSI ISSUE</div>
                        <div class="bg-body-tertiary border rounded-4 p-4">{!! nl2br(e($ticket->keterangan)) !!}</div>
                    </div>

                    <div>
                        <div class="font-weight-bolder text-dark mb-3">LAMPIRAN</div>
                        <div class="row g-3">
                            @forelse($ticket->attachments as $attachment)
                                <div class="col-md-6">
                                    <a href="{{ $attachment->image }}" target="_blank"
                                        class="bg-body-tertiary border rounded-4 p-3 d-flex justify-content-between align-items-center text-decoration-none text-dark">
                                        <span class="text-truncate mr-2">{{ basename(parse_url($attachment->image, PHP_URL_PATH)) }}</span>
                                        <span class="btn btn-dark btn-sm font-weight-bolder flex-shrink-0">Open</span>
                                    </a>
                                </div>
                            @empty
                                <div class="col-12 text-muted">Belum ada lampiran.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">TIMELINE HISTORY</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="vstack gap-3">
                        @forelse($ticket->histories as $history)
                            <div class="bg-body-tertiary border rounded-4 p-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="font-weight-bolder text-dark">{{ $history->userData?->nama ?: 'System' }}</div>
                                    <div class="text-muted font-size-sm">{{ optional($history->created_at)->format('d M Y H:i') }}</div>
                                </div>
                                <div>{!! nl2br(e($history->keterangan)) !!}</div>
                                @if($history->attachments?->count())
                                    <div class="mt-3 vstack gap-2">
                                        @foreach($history->attachments as $att)
                                            <a href="{{ $att->image }}" target="_blank" class="btn btn-sm btn-light text-left">
                                                <i class="bi bi-paperclip mr-1"></i>{{ basename(parse_url($att->image, PHP_URL_PATH)) }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-muted">Belum ada history.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">QUICK FACTS</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Status</span><strong><span class="badge text-bg-{{ $statusMeta['class'] }}">{{ $statusMeta['label'] }}</span></strong></div>
                    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Jenis</span><strong>{{ $ticket->type?->keterangan ?: '-' }}</strong></div>
                    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Opened</span><strong>{{ optional($ticket->created_at)->format('d M Y') ?: '-' }}</strong></div>
                    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Deadline</span><strong>{{ $ticket->dateline ? \Carbon\Carbon::parse($ticket->dateline)->format('d M Y') : '-' }}</strong></div>
                    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Manday</span><strong>{{ $ticket->hari_mandays ?: '-' }} hari</strong></div>
                    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Closed</span><strong>{{ $ticket->date_closed ? \Carbon\Carbon::parse($ticket->date_closed)->format('d M Y') : '-' }}</strong></div>
                    <div class="d-flex justify-content-between py-2"><span class="text-muted">Rating</span><strong>{{ $ticket->rate ? $ticket->rate . ' / 5' : 'Belum dinilai' }}</strong></div>
                </div>
            </div>

            @foreach($availableFlows as $flow)
                @include('tickets.partials.flow-card', ['flow' => $flow])
            @endforeach

            @if($isAdmin)
                <div class="card card-custom gutter-b border-dark">
                    <div class="card-header bg-dark flex-wrap">
                        <div class="card-title">
                            <h5 class="mb-0 text-white font-weight-bolder">EDIT TICKET (ADMIN)</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('tickets.admin.update', $ticket->ticketid) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="font-weight-bold font-size-sm">Status</label>
                                <select name="flag_ticket" class="form-control form-control-sm">
                                    @foreach($statuses as $stateKey => $stateLabel)
                                        <option value="{{ $stateKey }}" @selected($ticket->currentState() === $stateKey)>{{ $stateLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="font-weight-bold font-size-sm">Project</label>
                                <select name="project_id" class="form-control form-control-sm">
                                    @foreach($projects as $proj)
                                        <option value="{{ $proj->id }}" @selected($ticket->project_id == $proj->id)>{{ $proj->project_name ?? $proj->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="font-weight-bold font-size-sm">Modul</label>
                                <select name="module_id" class="form-control form-control-sm">
                                    @foreach($modules as $mod)
                                        <option value="{{ $mod->id }}" @selected($ticket->module_id == $mod->id)>{{ $mod->modul_name ?? $mod->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="font-weight-bold font-size-sm">Jenis Ticket</label>
                                <select name="issue_type_id" class="form-control form-control-sm">
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}" @selected($ticket->issue_type_id == $type->id)>{{ $type->keterangan ?? $type->description }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="font-weight-bold font-size-sm">Subjek</label>
                                <input type="text" name="subjek" value="{{ $ticket->subjek }}" class="form-control form-control-sm">
                            </div>
                            <div class="mb-3">
                                <label class="font-weight-bold font-size-sm">Deskripsi</label>
                                <textarea name="keterangan" rows="3" class="form-control form-control-sm">{{ $ticket->keterangan }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="font-weight-bold font-size-sm">Handler</label>
                                <select name="assigned_user_id" class="form-control form-control-sm">
                                    <option value="">- Belum ditugaskan -</option>
                                    @foreach($itUsers as $u)
                                        <option value="{{ $u->id }}" @selected($ticket->assigned_user_id == $u->id)>{{ $u->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="font-weight-bold font-size-sm">Manday</label>
                                <input type="number" name="mandays" min="0" value="{{ $ticket->hari_mandays }}" class="form-control form-control-sm" placeholder="Hari">
                            </div>
                            <div class="mb-3">
                                <label class="font-weight-bold font-size-sm">Tanggal Closed</label>
                                <input type="date" name="date_closed" value="{{ $ticket->date_closed }}" class="form-control form-control-sm">
                            </div>
                            <div class="mb-4">
                                <label class="font-weight-bold font-size-sm">Rating (0 = hapus rating)</label>
                                <select name="rate" class="form-control form-control-sm">
                                    <option value="0" @selected(!$ticket->rate)>- Belum dinilai -</option>
                                    @for($r = 1; $r <= 5; $r++)
                                        <option value="{{ $r }}" @selected((int) $ticket->rate === $r)>{{ $r }} bintang</option>
                                    @endfor
                                </select>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 font-weight-bolder">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            @endif

            @if($ticketUser->hasPermission(\App\Models\User::PERMISSION_TICKET_DELETE))
                <div class="card card-custom gutter-b">
                    <div class="card-body">
                        <form action="{{ route('tickets.destroy', $ticket->ticketid) }}" method="POST" onsubmit="return confirm('Hapus ticket ini secara permanen?')">
                            @csrf
                            <button type="submit" class="btn btn-light w-100 text-danger font-weight-bolder">Hapus Ticket</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
