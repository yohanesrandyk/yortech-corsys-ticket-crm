@extends('layouts.app')

@section('title', 'Kepuasan Pelanggan')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">LAPORAN KEPUASAN PELANGGAN
                    <span class="d-block text-muted pt-2 font-size-sm">Rata-rata rating per klien berdasarkan penilaian tiket yang diselesaikan</span>
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('tickets.feedback.export', array_merge(['dari' => $dari, 'sampai' => $sampai, 'format' => 'excel'], $filters)) }}"
                   class="btn btn-light-success btn-sm mr-3">
                    <i class="bi bi-file-earmark-excel mr-1"></i>Export Excel
                </a>
                <a href="{{ route('tickets.feedback.export', array_merge(['dari' => $dari, 'sampai' => $sampai, 'format' => 'pdf'], $filters)) }}"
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
                <div class="col-md-6 col-lg-3">
                    <select name="client" class="form-control">
                        <option value="">Semua Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" @selected(($filters['client'] ?? '') == $client->id)>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-md-6 col-lg-2">
                    <button class="btn btn-dark w-100 font-weight-bolder">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="row">
        <div class="col-md-4">
            <div class="card card-custom bg-light-primary gutter-b">
                <div class="card-body d-flex align-items-center">
                    <div class="symbol symbol-50 symbol-light-primary mr-5 flex-shrink-0">
                        <span class="symbol-label"><i class="bi bi-star-fill text-primary icon-lg"></i></span>
                    </div>
                    <div>
                        <div class="text-muted font-size-sm font-weight-bolder mb-1">Rata-rata Kepuasan</div>
                        <div class="font-size-h2 font-weight-bolder text-dark">{{ $avgOverall ? $avgOverall.' / 5' : '-' }}</div>
                        <div class="text-muted font-size-sm">Nilai keseluruhan dari seluruh rating yang masuk.</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom bg-light-success gutter-b">
                <div class="card-body d-flex align-items-center">
                    <div class="symbol symbol-50 symbol-light-success mr-5 flex-shrink-0">
                        <span class="symbol-label"><i class="bi bi-check-circle-fill text-success icon-lg"></i></span>
                    </div>
                    <div>
                        <div class="text-muted font-size-sm font-weight-bolder mb-1">Tiket Sudah Diberi Rating</div>
                        <div class="font-size-h2 font-weight-bolder text-dark">{{ $totalRated }}</div>
                        <div class="text-muted font-size-sm">Jumlah tiket yang sudah dinilai pelanggan.</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom bg-light-warning gutter-b">
                <div class="card-body d-flex align-items-center">
                    <div class="symbol symbol-50 symbol-light-warning mr-5 flex-shrink-0">
                        <span class="symbol-label"><i class="bi bi-hourglass-split text-warning icon-lg"></i></span>
                    </div>
                    <div>
                        <div class="text-muted font-size-sm font-weight-bolder mb-1">Belum Diberi Rating</div>
                        <div class="font-size-h2 font-weight-bolder text-dark">{{ $totalTickets - $totalRated }}</div>
                        <div class="text-muted font-size-sm">Tiket pada periode ini yang masih menunggu feedback.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Per-client table --}}
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">DETAIL PER KLIEN</h3>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                    <thead>
                        <tr class="text-uppercase">
                            <th>#</th>
                            <th>Klien</th>
                            <th class="text-center">Tiket Dinilai</th>
                            <th class="text-center">Rata-rata Rating</th>
                            <th class="text-center">Baik (4–5 ⭐)</th>
                            <th class="text-center">Cukup (3 ⭐)</th>
                            <th class="text-center">Perlu Perhatian (1–2 ⭐)</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perClient as $row)
                            @php $avg = (float) $row->avg_rating; @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="font-weight-bolder">{{ $row->client_name }}</td>
                                <td class="text-center">{{ $row->total_rated }}</td>
                                <td class="text-center">
                                    <span class="font-weight-bolder {{ $avg >= 4 ? 'text-success' : ($avg >= 3 ? 'text-warning' : 'text-danger') }}">
                                        {{ $avg }} / 5
                                    </span>
                                </td>
                                <td class="text-center text-success font-weight-bolder">{{ $row->rating_baik }}</td>
                                <td class="text-center text-warning font-weight-bolder">{{ $row->rating_cukup }}</td>
                                <td class="text-center text-danger font-weight-bolder">{{ $row->rating_buruk }}</td>
                                <td class="text-center">
                                    @if($avg >= 4)
                                        <span class="label label-light-success label-inline font-weight-bolder">Puas</span>
                                    @elseif($avg >= 3)
                                        <span class="label label-light-warning label-inline font-weight-bolder">Cukup</span>
                                    @else
                                        <span class="label label-light-danger label-inline font-weight-bolder">Perlu Perhatian</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-8">Belum ada data rating pada rentang waktu yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
