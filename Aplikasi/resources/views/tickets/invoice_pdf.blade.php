<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice Mandays</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 12px;
            margin: 28px;
        }

        .header {
            margin-bottom: 28px;
        }

        .eyebrow {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 6px;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 24px;
            color: #111827;
        }

        .muted {
            color: #6b7280;
        }

        .meta {
            width: 100%;
            margin-bottom: 20px;
        }

        .meta td {
            vertical-align: top;
            padding: 4px 0;
        }

        .meta-label {
            width: 140px;
            color: #6b7280;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        .summary th,
        .summary td {
            border: 1px solid #d1d5db;
            padding: 10px 12px;
        }

        .summary th {
            background: #f3f4f6;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .total-box {
            margin-top: 20px;
            width: 240px;
            margin-left: auto;
            border: 1px solid #d1d5db;
            border-radius: 8px;
        }

        .total-box td {
            padding: 10px 12px;
        }

        .total-box .grand-total {
            font-size: 18px;
            font-weight: bold;
            color: #b91c1c;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="eyebrow">Invoice Mandays</div>
        <h1>Overused Support Invoice</h1>
        <div class="muted">No. {{ $invoice->code }}</div>
        <div class="muted">Printed at {{ $printedAt->format('d M Y H:i') }}</div>
    </div>

    <table class="meta">
        <tr>
            <td class="meta-label">Client</td>
            <td>{{ $invoice->client?->name ?: '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Project</td>
            <td>{{ $invoice->project?->name ?: 'Semua Project' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Periode Invoice</td>
            <td>{{ optional($invoice->period_start)->format('d M Y') ?: '-' }} - {{ optional($invoice->period_end)->format('d M Y') ?: '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Status Pembayaran</td>
            <td>{{ $invoice->paid_at ? 'Paid pada '.optional($invoice->paid_at)->format('d M Y H:i') : 'Belum dibayar' }}</td>
        </tr>
    </table>

    <table class="summary">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th class="text-right">Nilai</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Sisa Free Mandays</td>
                <td class="text-right">{{ number_format($invoice->free_days) }}</td>
            </tr>
            <tr>
                <td>Used Mandays</td>
                <td class="text-right">{{ number_format($invoice->used_days) }}</td>
            </tr>
            <tr>
                <td>Overused Mandays</td>
                <td class="text-right">{{ number_format($invoice->overused_days) }}</td>
            </tr>
            <tr>
                <td>Cost per Day</td>
                <td class="text-right">Rp {{ number_format($invoice->cost_per_day, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table class="total-box">
        <tr>
            <td>Total Invoice</td>
            <td class="text-right grand-total">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
        </tr>
    </table>
</body>
</html>
