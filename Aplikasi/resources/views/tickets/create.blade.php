@extends('layouts.app')

@section('title', 'Buat Ticket')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h2 class="card-label font-weight-bolder text-dark">
                    <i class="bi bi-life-preserver mr-2"></i>
                    BUAT TICKET
                </h2>
            </div>
            <div class="card-toolbar">
                <span class="btn btn-dark font-weight-bolder btn-sm">
                    <i class="bi bi-upc-scan mr-1"></i>{{ $ticketNumber }}
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="font-size-h4 font-weight-bolder text-dark mb-3">Panduan Input</div>
                    <div class="text-muted mb-5">
                        Form ini digunakan untuk mencatat issue baru dari client agar masuk ke antrean support dan approval.
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-start mb-4">
                            <span class="symbol symbol-40  mr-3">
                                <span class="symbol-label"><i class="bi bi-diagram-3 text-dark"></i></span>
                            </span>
                            <div>
                                <div class="font-weight-bolder text-dark">Project</div>
                                <div class="text-muted font-size-sm">Pilih project yang sesuai dengan issue.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <span class="symbol symbol-40  mr-3">
                                <span class="symbol-label"><i class="bi bi-card-text text-dark"></i></span>
                            </span>
                            <div>
                                <div class="font-weight-bolder text-dark">Keterangan</div>
                                <div class="text-muted font-size-sm">Tuliskan gejala, langkah reproduksi, dan dampaknya.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <span class="symbol symbol-40  mr-3">
                                <span class="symbol-label"><i class="bi bi-paperclip text-dark"></i></span>
                            </span>
                            <div>
                                <div class="font-weight-bolder text-dark">Lampiran</div>
                                <div class="text-muted font-size-sm">Tambahkan screenshot atau file pendukung.</div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-custom alert-light-danger mb-0" role="alert">
                        <div class="alert-icon">
                            <i class="bi bi-info-circle-fill text-dark"></i>
                        </div>
                        <div class="alert-text">
                            Ticket akan otomatis masuk ke status <strong>Waiting Approval</strong> setelah disimpan.
                        </div>
                    </div>
                    @if($selectedClientId)
                        <div class="alert alert-custom alert-light-primary mt-4 mb-0" role="alert">
                            <div class="alert-icon">
                                <i class="bi bi-buildings text-dark"></i>
                            </div>
                            <div class="alert-text">
                                Form ini sedang dibuka dari konteks client, jadi daftar project sudah difokuskan ke client terkait.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card card-custom gutter-b">
                    <div class="card-header flex-wrap">
                        <div class="card-title">
                            <h3 class="card-label font-weight-bolder text-dark">FORM TICKET</h3>
                        </div>
                        <div class="card-toolbar">
                            <a href="{{ route('tickets.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali ke List</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Project</label>
                                    <select name="projectid" class="form-control">
                                        @foreach($projects as $project)
                                            <option value="{{ $project->projectid }}" @selected(old('projectid', $selectedProjectCode) == $project->projectid)>{{ $project->project_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Modul</label>
                                    <select name="modulid" class="form-control">
                                        @foreach($modules as $module)
                                            <option value="{{ $module->modulid }}" @selected(old('modulid') == $module->modulid)>{{ $module->modul_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Jenis Ticket</label>
                                    <select name="jns_ticket" class="form-control">
                                        @foreach($types as $type)
                                            <option value="{{ $type->jns_ticket }}" @selected(old('jns_ticket') == $type->jns_ticket)>{{ $type->keterangan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Subjek</label>
                                    <input type="text" name="subjek" value="{{ old('subjek') }}" class="form-control" placeholder="Ringkasan issue">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Keterangan</label>
                                    <textarea name="keterangan" rows="8" class="form-control" placeholder="Jelaskan issue, langkah reproduksi, dan impact operasional">{{ old('keterangan') }}</textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Lampiran</label>
                                    <input type="file" name="gambar[]" multiple class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                        <div class="text-muted font-size-sm py-2">
                            Pastikan data yang diinput sudah sesuai sebelum ticket dikirim.
                        </div>
                        <div class="d-flex flex-wrap">
                            <a href="{{ route('tickets.index') }}" class="btn btn-light mr-3 my-1">Batal</a>
                            <button type="submit" class="btn btn-dark font-weight-bolder my-1">Simpan Ticket</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
