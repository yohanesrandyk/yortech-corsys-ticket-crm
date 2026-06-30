@extends('layouts.app')

@section('title', 'Invoice Mandays')

@section('styles')
    @parent
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .invoice-print-area,
            .invoice-print-area * {
                visibility: visible;
            }

            .invoice-print-area {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                margin: 0;
                padding: 0;
            }

            .invoice-print-hide {
                display: none !important;
            }

            .invoice-print-area .card {
                border: 0 !important;
                box-shadow: none !important;
            }

            .invoice-print-area .table-responsive {
                overflow: visible !important;
            }
        }
    </style>
@endsection

@section('content')
    <div class="invoice-print-area">
        <div class="card card-custom gutter-b invoice-print-hide">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label font-weight-bolder text-dark">LAPORAN INVOICE MANDAYS
                        <span class="d-block text-muted pt-2 font-size-sm">Ringkasan overused support berdasarkan kontrak mandays aktif</span>
                    </h3>
                </div>
                <div class="card-toolbar">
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
                    <div class="col-md-6 col-lg-3">
                        <select name="client" class="form-control">
                            <option value="">Semua Client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" @selected(($filters['client'] ?? '') == $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-md-6 col-lg-3">
                        <select name="project" class="form-control">
                            <option value="">Semua Project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->code }}" @selected(($filters['project'] ?? '') == $project->code)>{{ $project->name }}</option>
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
                    <h3 class="card-label font-weight-bolder text-dark">KANDIDAT TAGIHAN
                        <span class="d-block text-muted pt-2 font-size-sm">Sistem menghitung sisa tagihan dari overused live dikurangi total hari yang sudah pernah di-invoice.</span>
                    </h3>
                </div>
            </div>
            <div class="card-body">
                @if(session('ticket_success'))
                    <div class="alert alert-success py-2 mb-4">{{ session('ticket_success') }}</div>
                @endif

                @if(session('ticket_error'))
                    <div class="alert alert-danger py-2 mb-4">{{ session('ticket_error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                        <thead>
                            <tr class="text-uppercase">
                                <th>#</th>
                                <th>Client</th>
                                <th>Project</th>
                                <th>Periode</th>
                                <th class="text-end">Sudah Diinvoice</th>
                                <th class="text-end">Sisa Ditagih</th>
                                <th class="text-end">Sisa Free Days</th>
                                <th class="text-end">Used Days</th>
                                <th class="text-end">Overused Days</th>
                                <th class="text-end">Biaya / Hari</th>
                                <th class="text-end">Total Tagihan</th>
                                <th class="text-center invoice-print-hide">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mandays as $item)
                                @php
                                    $invoicedOverused = (int) ($invoicedOverusedByMandays[$item->id] ?? 0);
                                    $remainingOverused = max(0, (int) $item->overused_days - $invoicedOverused);
                                    $remainingTotal = $remainingOverused * (int) $item->cost_per_day;
                                @endphp
                                <tr class="{{ $item->overused_days > 0 ? '' : 'text-muted' }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->project_name ?: 'Semua Project' }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($item->maintenance_start_date)->format('d M Y') }}
                                        &ndash;
                                        {{ \Carbon\Carbon::parse($item->maintenance_expiry_date)->format('d M Y') }}
                                    </td>
                                    <td class="text-end">{{ number_format($invoicedOverused) }}</td>
                                    <td class="text-end">
                                        @if($remainingOverused > 0)
                                            <span class="label label-light-warning label-inline font-weight-bolder">{{ number_format($remainingOverused) }}</span>
                                        @else
                                            <span class="text-success">0</span>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format($item->remaining_free_days) }}</td>
                                    <td class="text-end">{{ number_format($item->used_days) }}</td>
                                    <td class="text-end">
                                        @if($item->overused_days > 0)
                                            <span class="label label-light-danger label-inline font-weight-bolder">{{ number_format($item->overused_days) }}</span>
                                        @else
                                            <span class="text-success">0</span>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format($item->cost_per_day, 0, ',', '.') }}</td>
                                    <td nowrap class="text-end font-weight-bolder">
                                        @if($remainingTotal > 0)
                                            <span class="text-danger">Rp {{ number_format($remainingTotal, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-success">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center text-nowrap invoice-print-hide">
                                        @if($remainingTotal > 0)
                                            <form action="{{ route('tickets.invoice.store', ['mandaysId' => $item->id, 'dari' => $dari, 'sampai' => $sampai] + array_filter($filters)) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Buat snapshot invoice untuk sisa tagihan ini?')">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-icon btn-light-primary btn-sm"
                                                        title="Buat Invoice"
                                                        aria-label="Buat Invoice">
                                                    <i class="bi bi-receipt"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button"
                                                    class="btn btn-icon btn-secondary btn-sm"
                                                    title="Tidak Ada Sisa Tagihan"
                                                    aria-label="Tidak Ada Sisa Tagihan"
                                                    disabled>
                                                <i class="bi bi-check2"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-8">Belum ada kontrak mandays yang sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($mandays->isNotEmpty())
                            <tfoot>
                                <tr>
                                    <th colspan="10" class="text-end">Grand Total</th>
                                    <th nowrap class="text-end text-danger font-weight-bolder">
                                        Rp {{ number_format($mandays->sum(function ($item) use ($invoicedOverusedByMandays) { $remaining = max(0, (int) $item->overused_days - (int) ($invoicedOverusedByMandays[$item->id] ?? 0)); return $remaining * (int) $item->cost_per_day; }), 0, ',', '.') }}
                                    </th>
                                    <th class="invoice-print-hide"></th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label font-weight-bolder text-dark">INVOICE TERSIMPAN
                        <span class="d-block text-muted pt-2 font-size-sm">Snapshot invoice yang sudah dibuat. Status paid dan PDF selalu mengacu ke sini.</span>
                    </h3>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                        <thead>
                            <tr class="text-uppercase">
                                <th>#</th>
                                <th>Kode</th>
                                <th>Client</th>
                                <th>Project</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                                <th class="text-center invoice-print-hide">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="font-weight-bolder">{{ $invoice->code }}</td>
                                    <td>{{ $invoice->client?->name ?: '-' }}</td>
                                    <td>{{ $invoice->project?->name ?: 'Semua Project' }}</td>
                                    <td>
                                        {{ optional($invoice->period_start)->format('d M Y') ?: '-' }}
                                        &ndash;
                                        {{ optional($invoice->period_end)->format('d M Y') ?: '-' }}
                                    </td>
                                    <td>
                                        @if($invoice->isPaid())
                                            <span class="label label-light-success label-inline font-weight-bolder">Paid</span>
                                            <div class="text-muted font-size-sm mt-1">{{ optional($invoice->paid_at)->format('d M Y H:i') }}</div>
                                        @else
                                            <span class="label label-light-warning label-inline font-weight-bolder">Unpaid</span>
                                        @endif
                                    </td>
                                    <td nowrap class="text-end font-weight-bolder">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                                    <td class="text-center text-nowrap invoice-print-hide">
                                        <a href="{{ route('tickets.invoice.pdf', ['invoiceId' => $invoice->id, 'dari' => $dari, 'sampai' => $sampai] + array_filter($filters)) }}"
                                           class="btn btn-icon btn-light-danger btn-sm"
                                           target="_blank"
                                           title="PDF Invoice">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                        @if(! $invoice->isPaid())
                                            <form action="{{ route('tickets.invoice.mark-paid', ['invoiceId' => $invoice->id, 'dari' => $dari, 'sampai' => $sampai] + array_filter($filters)) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Tandai invoice ini sebagai paid?')">
                                                @csrf
                                                <button type="submit" class="btn btn-icon btn-light-success btn-sm" title="Mark as Paid" aria-label="Mark as Paid">
                                                    <i class="bi bi-check2-circle"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-icon btn-light-success btn-sm" title="Sudah Paid" aria-label="Sudah Paid" disabled>
                                                <i class="bi bi-check2-all"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-8">Belum ada invoice snapshot yang dibuat untuk filter ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
