<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1a1a2e; margin: 0; padding: 0; }
    .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #173153; padding-bottom: 10px; }
    .header h2 { margin: 0 0 2px; font-size: 14px; color: #173153; }
    .header p { margin: 0; color: #555; font-size: 9px; }
    .summary { display: table; width: 100%; margin-bottom: 16px; border-collapse: separate; }
    .summary-box { display: table-cell; width: 33%; border: 1px solid #e0e4f0; border-radius: 6px; padding: 10px 14px; text-align: center; }
    .summary-label { font-size: 8px; color: #7e8299; text-transform: uppercase; font-weight: bold; margin-bottom: 4px; }
    .summary-value { font-size: 18px; font-weight: 800; color: #173153; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #173153; color: #fff; padding: 6px 8px; text-align: center; font-size: 9px; }
    th:nth-child(2) { text-align: left; }
    td { padding: 5px 8px; border-bottom: 1px solid #e8eaf0; font-size: 9px; text-align: center; vertical-align: middle; }
    td:nth-child(2) { text-align: left; font-weight: 600; }
    tr:nth-child(even) td { background: #f7f8fc; }
    .badge { padding: 2px 8px; border-radius: 10px; font-size: 8px; font-weight: bold; }
    .badge-puas     { background: #dcfce7; color: #15803d; }
    .badge-cukup    { background: #fef9c3; color: #854d0e; }
    .badge-perhatian{ background: #fee2e2; color: #b91c1c; }
    .avg-puas    { color: #15803d; font-weight: bold; }
    .avg-cukup   { color: #ca8a04; font-weight: bold; }
    .avg-buruk   { color: #dc2626; font-weight: bold; }
    .footer { margin-top: 14px; font-size: 8px; color: #999; text-align: right; }
</style>
</head>
<body>
<div class="header">
    <h2>Laporan Kepuasan Pelanggan</h2>
    <p>PT Intisoft Mitra Sejahtera &mdash; CorSys Ticket Support</p>
    <p>Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}</p>
</div>

<table style="width:100%; margin-bottom:16px; border:none;">
    <tr>
        <td style="border:1px solid #dde0ea; padding:10px; text-align:center; width:33%;">
            <div style="font-size:8px; color:#7e8299; text-transform:uppercase; font-weight:bold; margin-bottom:4px;">Rata-rata Kepuasan</div>
            <div style="font-size:18px; font-weight:800; color:#173153;">{{ $avgOverall ? $avgOverall.' / 5' : '-' }}</div>
        </td>
        <td style="border:1px solid #dde0ea; padding:10px; text-align:center; width:33%;">
            <div style="font-size:8px; color:#7e8299; text-transform:uppercase; font-weight:bold; margin-bottom:4px;">Tiket Sudah Diberi Rating</div>
            <div style="font-size:18px; font-weight:800; color:#173153;">{{ $totalRated }}</div>
        </td>
        <td style="border:1px solid #dde0ea; padding:10px; text-align:center; width:33%;">
            <div style="font-size:8px; color:#7e8299; text-transform:uppercase; font-weight:bold; margin-bottom:4px;">Belum Diberi Rating</div>
            <div style="font-size:18px; font-weight:800; color:#173153;">{{ $totalTickets - $totalRated }}</div>
        </td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th style="text-align:center;">#</th>
            <th style="text-align:left;">Klien</th>
            <th>Tiket Dinilai</th>
            <th>Rata-rata Rating</th>
            <th>Baik (4–5)</th>
            <th>Cukup (3)</th>
            <th>Perlu Perhatian (1–2)</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($perClient as $i => $row)
            @php $avg = (float) $row->avg_rating; @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row->client_name }}</td>
                <td>{{ $row->total_rated }}</td>
                <td class="{{ $avg >= 4 ? 'avg-puas' : ($avg >= 3 ? 'avg-cukup' : 'avg-buruk') }}">
                    {{ $avg }} / 5
                </td>
                <td style="color:#15803d;">{{ $row->rating_baik }}</td>
                <td style="color:#ca8a04;">{{ $row->rating_cukup }}</td>
                <td style="color:#dc2626;">{{ $row->rating_buruk }}</td>
                <td>
                    @if($avg >= 4)
                        <span class="badge badge-puas">Puas</span>
                    @elseif($avg >= 3)
                        <span class="badge badge-cukup">Cukup</span>
                    @else
                        <span class="badge badge-perhatian">Perlu Perhatian</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align:center; color:#999; padding:20px;">Belum ada data rating.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Dicetak: {{ now()->format('d M Y H:i') }} &nbsp;|&nbsp; Total: {{ count($perClient) }} klien
</div>
</body>
</html>
