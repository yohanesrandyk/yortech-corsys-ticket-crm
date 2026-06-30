<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1a1a2e; margin: 0; padding: 0; }
    .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #173153; padding-bottom: 10px; }
    .header h2 { margin: 0 0 2px; font-size: 14px; color: #173153; }
    .header p { margin: 0; color: #555; font-size: 9px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #173153; color: #fff; padding: 6px 8px; text-align: left; font-size: 9px; }
    td { padding: 5px 8px; border-bottom: 1px solid #e8eaf0; font-size: 9px; vertical-align: top; }
    tr:nth-child(even) td { background: #f7f8fc; }
    .badge { padding: 2px 6px; border-radius: 10px; font-size: 8px; font-weight: bold; }
    .badge-open      { background: #e2e8f0; color: #475569; }
    .badge-handle    { background: #dbeafe; color: #1d4ed8; }
    .badge-done      { background: #ede9fe; color: #6d28d9; }
    .badge-closed    { background: #dcfce7; color: #15803d; }
    .badge-rehandle  { background: #fee2e2; color: #b91c1c; }
    .footer { margin-top: 14px; font-size: 8px; color: #999; text-align: right; }
    .empty { text-align: center; color: #999; padding: 20px; }
</style>
</head>
<body>
<div class="header">
    <h2>Laporan Tiket</h2>
    <p>PT Intisoft Mitra Sejahtera &mdash; CorSys Ticket Support</p>
    <p>Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Ticket ID</th>
            <th>Client</th>
            <th>Project</th>
            <th>Subject</th>
            <th>Pembuat</th>
            <th>Handler</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tickets as $i => $ticket)
            @php
                $ticketState = \App\Models\Flow::stateFrom($ticket->flow_action_key ?? null);
                $badgeClass = match($ticketState) {
                    'on_handle' => 'badge-handle',
                    'done_it'   => 'badge-done',
                    'closed'    => 'badge-closed',
                    'rehandle'  => 'badge-rehandle',
                    default     => 'badge-open',
                };
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $ticket->ticketid }}</td>
                <td>{{ $ticket->client_name ?: '-' }}</td>
                <td>{{ $ticket->project_name ?: '-' }}</td>
                <td>{{ $ticket->subjek }}</td>
                <td>{{ $ticket->usercreated ?: '-' }}</td>
                <td>{{ $ticket->nama ?: '-' }}</td>
                <td><span class="badge {{ $badgeClass }}">{{ \App\Models\Flow::labelForState($ticketState) }}</span></td>
                <td>{{ $ticket->created_at ? \Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y') : '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="empty">Tidak ada data pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Dicetak: {{ now()->format('d M Y H:i') }} &nbsp;|&nbsp; Total: {{ count($tickets) }} tiket
</div>
</body>
</html>
