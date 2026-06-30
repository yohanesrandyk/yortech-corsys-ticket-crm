@php
    $headerClass = match ($flow->button_variant) {
        'info' => 'bg-info',
        'primary' => 'bg-primary',
        'success' => 'bg-success',
        'danger' => 'bg-danger',
        'warning' => 'bg-warning',
        'dark' => 'bg-dark',
        default => '',
    };
    $headerTextClass = in_array($flow->button_variant, ['warning'], true) ? 'text-dark' : 'text-white';
    $borderClass = $flow->button_variant ? 'border-'.strtolower($flow->button_variant) : '';
@endphp

<div class="card card-custom gutter-b {{ $borderClass }}">
    <div class="card-header {{ $headerClass }} flex-wrap">
        <div class="card-title">
            <h5 class="mb-0 {{ $headerTextClass }} font-weight-bolder">{{ strtoupper($flow->name) }}</h5>
        </div>
    </div>
    <div class="card-body">
        @if($flow->help_text)
            <p class="text-muted font-size-sm mb-3">{{ $flow->help_text }}</p>
        @endif

        @switch($flow->action_key)
            @case('assign_ticket')
            @case('assign_rehandle')
                <form action="{{ route('tickets.update', $ticket->ticketid) }}" method="POST">
                    @csrf
                    <input type="hidden" name="flow_code" value="{{ $flow->code }}">
                    <div class="mb-3">
                        <label class="font-weight-bold">Ditugaskan kepada</label>
                        <select name="assigned_user_id" class="form-control">
                            @if($flow->action_key === 'assign_rehandle')
                                <option value="">Tetap ke handler saat ini ({{ $ticket->handler?->nama ?: '-' }})</option>
                            @endif
                            <option value="{{ $ticketUser->id }}">Tangani sendiri ({{ $ticketUser->nama }})</option>
                            @foreach($itUsers as $u)
                                @if($u->id !== $ticketUser->id)
                                    <option value="{{ $u->id }}" @selected($ticket->assigned_user_id == $u->id)>{{ $u->nama }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="font-weight-bold">{{ $flow->action_key === 'assign_rehandle' ? 'Instruksi (opsional)' : 'Catatan (opsional)' }}</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Tambahkan arahan penanganan..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-{{ $flow->button_variant }} w-100 font-weight-bolder {{ $flow->button_variant === 'warning' ? 'text-dark' : 'text-white' }}">{{ $flow->button_label }}</button>
                </form>
                @break

            @case('claim_ticket')
            @case('claim_rehandle')
                <form action="{{ route('tickets.update', $ticket->ticketid) }}" method="POST">
                    @csrf
                    <input type="hidden" name="flow_code" value="{{ $flow->code }}">
                    <div class="mb-4">
                        <label class="font-weight-bold">Catatan (opsional)</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Rencana penanganan..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-{{ $flow->button_variant }} w-100 font-weight-bolder {{ $flow->button_variant === 'warning' ? 'text-dark' : 'text-white' }}">{{ $flow->button_label }}</button>
                </form>
                @break

            @case('mark_done')
                <form action="{{ route('tickets.update', $ticket->ticketid) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="flow_code" value="{{ $flow->code }}">
                    <div class="mb-3">
                        <label class="font-weight-bold">Keterangan Penyelesaian</label>
                        <textarea name="keterangan" rows="4" class="form-control" placeholder="Jelaskan solusi yang diterapkan..." required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="font-weight-bold">Lampiran Bukti</label>
                        <input type="file" name="gambar[]" multiple class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 font-weight-bolder">{{ $flow->button_label }}</button>
                </form>
                @break

            @case('close_ticket')
                <form action="{{ route('tickets.update', $ticket->ticketid) }}" method="POST">
                    @csrf
                    <input type="hidden" name="flow_code" value="{{ $flow->code }}">
                    <div class="mb-3">
                        <label class="font-weight-bold">Rating Kepuasan (opsional)</label>
                        <select name="rating" class="form-control">
                            <option value="">Lewati...</option>
                            @for($r = 1; $r <= 5; $r++)
                                <option value="{{ $r }}">{{ $r }} - @if($r==1)Sangat Buruk @elseif($r==2)Buruk @elseif($r==3)Cukup @elseif($r==4)Baik @else Sangat Baik @endif</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="font-weight-bold">Catatan (opsional)</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Catatan penutupan..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100 font-weight-bolder">{{ $flow->button_label }}</button>
                </form>
                @break

            @case('request_rehandle')
                <form action="{{ route('tickets.update', $ticket->ticketid) }}" method="POST" onsubmit="return confirm('Kembalikan ticket untuk re-handle?')">
                    @csrf
                    <input type="hidden" name="flow_code" value="{{ $flow->code }}">
                    <div class="mb-4">
                        <label class="font-weight-bold">Alasan Pengembalian</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Jelaskan kendala yang masih ada..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 font-weight-bolder">{{ $flow->button_label }}</button>
                </form>
                @break

            @case('rate_ticket')
                <form action="{{ route('tickets.update', $ticket->ticketid) }}" method="POST">
                    @csrf
                    <input type="hidden" name="flow_code" value="{{ $flow->code }}">
                    <div class="mb-4">
                        <label class="font-weight-bold">Rating Kepuasan (1-5)</label>
                        <select name="rating" class="form-control" required>
                            <option value="">Pilih rating...</option>
                            @for($r = 1; $r <= 5; $r++)
                                <option value="{{ $r }}">{{ $r }} - @if($r==1)Sangat Buruk @elseif($r==2)Buruk @elseif($r==3)Cukup @elseif($r==4)Baik @else Sangat Baik @endif</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100 font-weight-bolder">{{ $flow->button_label }}</button>
                </form>
                @break

            @case('update_mandays')
                <form action="{{ route('tickets.update', $ticket->ticketid) }}" method="POST">
                    @csrf
                    <input type="hidden" name="flow_code" value="{{ $flow->code }}">
                    <div class="mb-4">
                        <label class="font-weight-bold">Jumlah Manday (hari)</label>
                        <input type="number" name="mandays" min="0" class="form-control" value="{{ $ticket->hari_mandays ?: '' }}" placeholder="Misal: 2">
                    </div>
                    <button type="submit" class="btn btn-dark w-100 font-weight-bolder">{{ $flow->button_label }}</button>
                </form>
                @break

            @case('update_risk')
                <form action="{{ route('tickets.update', $ticket->ticketid) }}" method="POST">
                    @csrf
                    <input type="hidden" name="flow_code" value="{{ $flow->code }}">
                    <div class="mb-4">
                        <select name="risk" class="form-control">
                            <option value="1" @selected((int) $ticket->risk === 1)>High</option>
                            <option value="2" @selected((int) $ticket->risk === 2)>Medium</option>
                            <option value="3" @selected((int) $ticket->risk === 3)>Low</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-secondary w-100 font-weight-bolder">{{ $flow->button_label }}</button>
                </form>
                @break
        @endswitch
    </div>
</div>
