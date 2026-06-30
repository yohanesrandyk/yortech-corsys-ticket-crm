@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Hero --}}
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body p-lg-5">
            <div class="text-uppercase small fw-bolder mb-2">Dashboard</div>
            <div class="font-size-h2 font-weight-bolder mb-2">Halo, {{ $ticketUser->name }}!</div>
            <div class="text-white-50">Selamat datang di CorSys Ticket Support CRM.</div>
        </div>
    </div>

    {{-- Date Filter (Manager / Admin only) --}}
    @if($isManagerOrAdmin)
    <div class="card card-custom gutter-b">
        <div class="card-body py-5">
            <form class="d-flex align-items-end flex-wrap" style="gap:1rem">
                <div>
                    <label class="font-weight-bold text-dark font-size-sm mb-1 d-block">Dari</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-solid">
                </div>
                <div>
                    <label class="font-weight-bold text-dark font-size-sm mb-1 d-block">Sampai</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-solid">
                </div>
                <button type="submit" class="btn btn-primary font-weight-bolder">
                    <i class="bi bi-arrow-clockwise mr-1"></i> Refresh
                </button>
            </form>
        </div>
    </div>
    @endif

    {{-- ===== CLIENT / SUPER CLIENT stats ===== --}}
    @if($isClientSide)
    <div class="row">
        <div class="col-md-6">
            <div class="card card-custom bg-light-success card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-success mb-5">
                        <span class="symbol-label"><i class="bi bi-check2-circle text-success fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeClient->selesai ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Ticket Selesai</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom bg-light-warning card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-warning mb-5">
                        <span class="symbol-label"><i class="bi bi-hourglass-split text-warning fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeClient->ongoing ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Ticket Berjalan</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ===== ENGINEER stats ===== --}}
    @if($isEngineer)
    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-light-primary card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-primary mb-5">
                        <span class="symbol-label"><i class="bi bi-life-preserver text-primary fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeIt->ticket_handle ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Handled</div>
                    <div class="text-muted font-size-xs mt-1">Total ticket yang pernah Anda tangani</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-light-info card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-info mb-5">
                        <span class="symbol-label"><i class="bi bi-eye text-info fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeIt->ticket_checked ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Checked</div>
                    <div class="text-muted font-size-xs mt-1">Ticket yang masuk tahap checking</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-light-success card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-success mb-5">
                        <span class="symbol-label"><i class="bi bi-patch-check text-success fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeIt->ticket_approved ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Approved</div>
                    <div class="text-muted font-size-xs mt-1">Ticket yang disetujui client</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-light-danger card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-danger mb-5">
                        <span class="symbol-label"><i class="bi bi-arrow-repeat text-danger fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeIt->ticket_got_rejected ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Re-Issue</div>
                    <div class="text-muted font-size-xs mt-1">Ticket yang kembali dibuka</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ===== MANAGER / ADMIN stats ===== --}}
    @if($isManagerOrAdmin)
    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-light-success card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-success mb-5">
                        <span class="symbol-label"><i class="bi bi-check2-all text-success fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeManager->selesai_tepat_waktu ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Closed On Time</div>
                    <div class="text-muted font-size-xs mt-1">Selesai tepat di target</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-light-info card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-info mb-5">
                        <span class="symbol-label"><i class="bi bi-lightning-charge text-info fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeManager->selesai_awal_waktu ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Closed Early</div>
                    <div class="text-muted font-size-xs mt-1">Selesai lebih cepat dari target</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-light-danger card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-danger mb-5">
                        <span class="symbol-label"><i class="bi bi-clock-history text-danger fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeManager->selesai_lewat_waktu ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Closed Late</div>
                    <div class="text-muted font-size-xs mt-1">Selesai melewati target</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom bg-light-warning card-stretch gutter-b">
                <div class="card-body">
                    <div class="symbol symbol-50 symbol-light-warning mb-5">
                        <span class="symbol-label"><i class="bi bi-inbox text-warning fs-2x"></i></span>
                    </div>
                    <div class="font-weight-bolder text-dark-75 font-size-h2 mb-1">{{ $homeManager->tiket_ongoing ?? 0 }}</div>
                    <div class="font-weight-bold text-muted font-size-sm">Open Ticket</div>
                    <div class="text-muted font-size-xs mt-1">Ticket masih aktif saat ini</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== TABLES: Point + Progress ===== --}}
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom card-stretch gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <span class="card-icon"><i class="bi bi-trophy text-warning fs-2"></i></span>
                        <h3 class="card-label font-weight-bolder text-dark">Point Summary</h3>
                    </div>
                </div>
                <div class="card-body pt-3">
                    <div class="table-responsive">
                        <table class="table table-separate table-head-custom js-metronic-datatable" data-page-length="5" data-searching="false">
                            <thead>
                                <tr>
                                    <th class="text-muted font-size-sm">#</th>
                                    <th class="text-muted font-size-sm">Developer</th>
                                    <th class="text-end text-muted font-size-sm">Point</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pointUser as $item)
                                    <tr>
                                        <td class="text-muted">{{ $loop->iteration }}</td>
                                        <td class="font-weight-bolder text-dark-75">{{ $item->nama }}</td>
                                        <td class="text-end">
                                            <span class="label label-light-primary label-inline font-weight-bolder">
                                                {{ number_format($item->total ?? 0, 0) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-5">
                                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                            Belum ada data point pada rentang ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card card-custom card-stretch gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <span class="card-icon"><i class="bi bi-bar-chart-line text-primary fs-2"></i></span>
                        <h3 class="card-label font-weight-bolder text-dark">Developer Progress</h3>
                    </div>
                </div>
                <div class="card-body pt-3">
                    <div class="table-responsive">
                        <table class="table table-separate table-head-custom js-metronic-datatable" data-page-length="10">
                            <thead>
                                <tr>
                                    <th class="text-muted font-size-sm">#</th>
                                    <th class="text-muted font-size-sm">Developer</th>
                                    <th class="text-muted font-size-sm">Closed</th>
                                    <th class="text-muted font-size-sm">Checked</th>
                                    <th class="text-muted font-size-sm"><span class="text-info">Early</span></th>
                                    <th class="text-muted font-size-sm"><span class="text-success">On Time</span></th>
                                    <th class="text-muted font-size-sm"><span class="text-danger">Late</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($userProgress as $item)
                                    <tr>
                                        <td class="text-muted">{{ $loop->iteration }}</td>
                                        <td class="font-weight-bolder text-dark-75">{{ $item->nama }}</td>
                                        <td>{{ $item->tiket_selesai }}</td>
                                        <td>{{ $item->tiket_checked }}</td>
                                        <td><span class="text-info font-weight-bold">{{ $item->selesai_awal_waktu }}</span></td>
                                        <td><span class="text-success font-weight-bold">{{ $item->selesai_tepat_waktu }}</span></td>
                                        <td><span class="text-danger font-weight-bold">{{ $item->selesai_lewat_waktu }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-5">
                                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                            Belum ada progress developer pada rentang ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== CRM: Feedback + Low Rating ===== --}}
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom card-stretch gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <span class="card-icon"><i class="bi bi-star-half text-warning fs-2"></i></span>
                        <h3 class="card-label font-weight-bolder text-dark">Kepuasan Pelanggan</h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('tickets.feedback') }}" class="btn btn-sm btn-light-primary font-weight-bold">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                <div class="card-body d-flex flex-column justify-content-center align-items-center text-center py-10">
                    @if($feedbackSummary && $feedbackSummary->avg_bulan_ini)
                        @php $avg = (float) $feedbackSummary->avg_bulan_ini; @endphp
                        <div class="{{ $avg >= 4 ? 'text-success' : ($avg >= 3 ? 'text-warning' : 'text-danger') }} font-size-h1 font-weight-bolder">
                            {{ $avg }}
                        </div>
                        <div class="text-muted font-size-sm mb-3">
                            dari 5 · {{ $feedbackSummary->total_rated }} tiket dinilai
                        </div>
                        @if($avg >= 4)
                            <span class="label label-xl label-light-success label-inline font-weight-bolder px-5 py-3">
                                <i class="bi bi-emoji-smile text-success mr-1"></i> Pelanggan Puas
                            </span>
                        @elseif($avg >= 3)
                            <span class="label label-xl label-light-warning label-inline font-weight-bolder px-5 py-3">
                                <i class="bi bi-emoji-neutral text-warning mr-1"></i> Perlu Ditingkatkan
                            </span>
                        @else
                            <span class="label label-xl label-light-danger label-inline font-weight-bolder px-5 py-3">
                                <i class="bi bi-emoji-frown text-danger mr-1"></i> Kritis — Perlu Tindakan
                            </span>
                        @endif
                    @else
                        <i class="bi bi-bar-chart fs-2x text-muted mb-3"></i>
                        <div class="text-muted font-size-sm">Belum ada data rating pada periode ini.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card card-custom card-stretch gutter-b">
                <div class="card-header">
                    <div class="card-title">
                        <span class="card-icon"><i class="bi bi-exclamation-triangle text-danger fs-2"></i></span>
                        <h3 class="card-label font-weight-bolder text-dark">
                            Klien Perlu Perhatian
                            <small class="text-muted font-weight-normal font-size-sm ml-2">Rating &lt; 3</small>
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-3">
                    @if(count($lowRatingClients) > 0)
                        <div class="table-responsive">
                            <table class="table table-separate table-head-custom">
                                <thead>
                                    <tr>
                                        <th class="text-muted font-size-sm">#</th>
                                        <th class="text-muted font-size-sm">Klien</th>
                                        <th class="text-end text-muted font-size-sm">Rata-rata Rating</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lowRatingClients as $item)
                                        <tr>
                                            <td class="text-muted">{{ $loop->iteration }}</td>
                                            <td class="font-weight-bolder text-dark-75">{{ $item->client_name }}</td>
                                            <td class="text-end">
                                                <span class="label label-light-danger label-inline font-weight-bolder">
                                                    {{ $item->avg_rating }} / 5
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="d-flex flex-column align-items-center justify-content-center py-10 text-center">
                            <i class="bi bi-emoji-smile fs-2x text-success mb-3"></i>
                            <div class="font-weight-bold text-dark-75">Semua klien aman</div>
                            <div class="text-muted font-size-sm">Tidak ada klien dengan rating &lt; 3 pada periode ini.</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

@endsection
