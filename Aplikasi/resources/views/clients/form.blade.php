@extends('layouts.app')

@section('title', $isEdit ? 'Edit Client' : 'Tambah Client')

@section('content')
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom gutter-b"><div class="card-body">
                <div class="font-size-h4 font-weight-bolder text-dark mb-3">Panduan Client</div>
                <div class="text-muted mb-5">Data client menjadi dasar relasi project, ticket, dan kontrak support.</div>
                <div class="d-flex align-items-start mb-4"><span class="symbol symbol-40  mr-3"><span class="symbol-label"><i class="bi bi-buildings text-dark"></i></span></span><div><div class="font-weight-bolder text-dark">Identitas</div><div class="text-muted font-size-sm">Nama dan alamat perusahaan.</div></div></div>
                <div class="d-flex align-items-start mb-4"><span class="symbol symbol-40  mr-3"><span class="symbol-label"><i class="bi bi-envelope text-dark"></i></span></span><div><div class="font-weight-bolder text-dark">Kontak</div><div class="text-muted font-size-sm">Email dan nomor telepon aktif.</div></div></div>
                <div class="d-flex align-items-start"><span class="symbol symbol-40  mr-3"><span class="symbol-label"><i class="bi bi-calendar-range text-dark"></i></span></span><div><div class="font-weight-bolder text-dark">Kontrak</div><div class="text-muted font-size-sm">Tanggal MOU sebagai acuan support.</div></div></div>
            </div></div>
        </div>
        <div class="col-xl-8">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap"><div class="card-title"><h3 class="card-label font-weight-bolder text-dark">{{ $isEdit ? 'EDIT CLIENT' : 'TAMBAH CLIENT' }}</h3></div><div class="card-toolbar"><a href="{{ route('clients.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali</a></div></div>
                <form method="POST" action="{{ $isEdit ? route('clients.update', $client->id) : route('clients.store') }}">@csrf
                    <div class="card-body">
                        <div class="form-group"><label class="font-weight-bold">Nama Client</label><input type="text" name="name" value="{{ old('name', $client->name) }}" class="form-control" required></div>
                        <div class="form-group"><label class="font-weight-bold">Alamat</label><input type="text" name="address" value="{{ old('address', $client->address) }}" class="form-control" required></div>
                        <div class="form-row">
                            <div class="form-group col-md-6"><label class="font-weight-bold">Area</label><input type="text" name="area" value="{{ old('area', $client->area) }}" class="form-control" required></div>
                            <div class="form-group col-md-6"><label class="font-weight-bold">Telepon</label><input type="text" name="phn" value="{{ old('phn', $client->phn) }}" class="form-control" required></div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6"><label class="font-weight-bold">Email</label><input type="email" name="email" value="{{ old('email', $client->email) }}" class="form-control" required></div>
                            <div class="form-group col-md-6"><label class="font-weight-bold">Tanggal MOU</label><input type="date" name="mou_date" value="{{ old('mou_date', $client->mou_date) }}" class="form-control" required></div>
                        </div>
                        <div class="form-row mb-0">
                            <div class="form-group col-md-6"><label class="font-weight-bold">Website</label><input type="text" name="website" value="{{ old('website', $client->website) }}" class="form-control"></div>
                            <div class="form-group col-md-6"><label class="font-weight-bold">Logo</label><input type="text" name="logo" value="{{ old('logo', $client->logo) }}" class="form-control"></div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap"><div class="text-muted font-size-sm py-2">Pastikan data client valid sebelum disimpan.</div><button class="btn btn-dark font-weight-bolder">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Client' }}</button></div>
                </form>
            </div>
        </div>
    </div>
@endsection
