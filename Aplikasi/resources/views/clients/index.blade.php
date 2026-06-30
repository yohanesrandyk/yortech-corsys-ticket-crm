@extends('layouts.app')

@section('title', 'Clients')

@section('content')
    <div class="card card-custom custom-intro gutter-b">
        <div class="card-body  p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <div class="text-uppercase small fw-bolder mb-2">Master Data</div>
                    <div class="font-size-h2 font-weight-bolder mb-2">Kelola data client</div>
                    <div class="text-white-50">Data client menjadi fondasi untuk project, ticket, dan kontrak support.</div>
                </div>
                <div class="custom-pill mt-3 mt-lg-0">{{ $clients->count() }} Client</div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">LIST CLIENT
                    <span class="d-block text-muted pt-2 font-size-sm">{{ $clients->count() }} data client terdaftar</span>
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('clients.create') }}" class="btn btn-dark font-weight-bolder btn-sm"><i class="bi bi-plus-lg mr-1"></i>Tambah Client</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-separate table-head-custom table-vertical-center js-metronic-datatable">
                    <thead>
                        <tr class="text-uppercase">
                            <th>Client</th><th>Kontak</th><th>CRM Ringkas</th><th>Health Score</th><th>MOU</th><th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                            <tr>
                                <td><div class="font-weight-bolder">{{ $client->name }}</div><div class="text-muted font-size-sm">{{ $client->address }}</div></td>
                                <td><div>{{ $client->email }}</div><div class="text-muted font-size-sm">{{ $client->phn }} - {{ $client->area }}</div></td>
                                <td>
                                    <div class="font-weight-bolder">{{ $client->projects_count }} Project</div>
                                    <div class="text-muted font-size-sm">{{ $client->users_count }} User, {{ $client->tickets_count }} Ticket</div>
                                </td>
                                <td>
                                    @php
                                        $hs = $healthScores[$client->id] ?? 50;
                                        [$hsColor, $hsLabel] = match(true) {
                                            $hs >= 70 => ['success', 'Sehat'],
                                            $hs >= 40 => ['warning', 'Perlu Perhatian'],
                                            default   => ['danger',  'Berisiko'],
                                        };
                                    @endphp
                                    <span class="badge badge-{{ $hsColor }}" title="Skor: {{ $hs }}/100">
                                        {{ $hsLabel }}
                                    </span>
                                    <div class="text-muted font-size-xs mt-1">{{ $hs }}/100</div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($client->mou_date)->format('d/m/Y') }}</td>
                                <td nowrap class="text-right">
                                    <a href="{{ route('clients.show', $client->id) }}" class="btn btn-sm btn-icon btn-light-info mr-2" title="Lihat CRM client" aria-label="Lihat CRM client">
                                        <i class="bi bi-person-vcard"></i>
                                    </a>
                                    <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-sm btn-icon btn-light-primary mr-2" title="Edit client" aria-label="Edit client">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('clients.destroy', $client->id) }}" class="d-inline" onsubmit="return confirm('Hapus client ini?')">@csrf<button class="btn btn-sm btn-icon btn-light-danger" title="Hapus client" aria-label="Hapus client"><i class="bi bi-trash"></i></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-10">Belum ada data client.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
