@extends('layouts.app')

@section('title', $isEdit ? 'Edit Kontak' : 'Tambah Kontak')

@section('content')
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom gutter-b">
                <div class="card-body">
                    <div class="font-size-h4 font-weight-bolder text-dark mb-3">Panduan Kontak</div>
                    <div class="text-muted mb-5">Kontak mewakili individu yang berinteraksi dengan sistem — baik tim internal maupun perwakilan client.</div>
                    <div class="d-flex align-items-start mb-4">
                        <span class="symbol symbol-40 mr-3"><span class="symbol-label"><i class="bi bi-person text-dark"></i></span></span>
                        <div>
                            <div class="font-weight-bolder text-dark">Identitas</div>
                            <div class="text-muted font-size-sm">Nama, jabatan, email, dan nomor HP kontak.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-4">
                        <span class="symbol symbol-40 mr-3"><span class="symbol-label"><i class="bi bi-shield-lock text-dark"></i></span></span>
                        <div>
                            <div class="font-weight-bolder text-dark">Peran Sistem</div>
                            <div class="text-muted font-size-sm">Tentukan hak akses sesuai keterlibatan kontak dalam workflow ticket.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <span class="symbol symbol-40 mr-3"><span class="symbol-label"><i class="bi bi-buildings text-dark"></i></span></span>
                        <div>
                            <div class="font-weight-bolder text-dark">Client</div>
                            <div class="text-muted font-size-sm">Hubungkan ke client bila kontak bersifat client-side.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label font-weight-bolder text-dark">{{ $isEdit ? 'EDIT KONTAK' : 'TAMBAH KONTAK' }}</h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('users.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali</a>
                    </div>
                </div>

                <form method="POST" action="{{ $isEdit ? route('users.update', $userModel->id) : route('users.store') }}">
                    @csrf
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger py-2 mb-4">
                                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <div class="form-row">
                            <div class="form-group col-md-7">
                                <label class="font-weight-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" value="{{ old('nama', $userModel->nama) }}" class="form-control" required maxlength="100">
                            </div>
                            <div class="form-group col-md-5">
                                <label class="font-weight-bold">Jabatan / Posisi</label>
                                <input type="text" name="position" value="{{ old('position', $userModel->position) }}" class="form-control" placeholder="mis. IT Manager, Developer" maxlength="100">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $userModel->email) }}" class="form-control" required maxlength="100">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">No. HP / WhatsApp</label>
                                <input type="text" name="nohp" value="{{ old('nohp', $userModel->nohp) }}" class="form-control" placeholder="08xx" maxlength="20">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Peran Sistem <span class="text-danger">*</span></label>
                                <select name="level_user" class="form-control" required>
                                    @foreach($roleOptions as $key => $label)
                                        <option value="{{ $key }}" @selected(old('level_user', $userModel->level_user) === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Client</label>
                                <select name="clientid" class="form-control">
                                    <option value="">Tanpa client</option>
                                    @foreach($clientOptions as $client)
                                        <option value="{{ $client->id }}" @selected((string) old('clientid', $userModel->clientid) === (string) $client->id)>{{ $client->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Wajib diisi untuk peran Client / Super Client.</small>
                            </div>
                        </div>

                        <div class="form-row mb-0">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Username (Login ID) <span class="text-danger">*</span></label>
                                <input type="text" name="userid" value="{{ old('userid', $userModel->userid) }}" class="form-control" required maxlength="30">
                            </div>
                            <div class="form-group col-md-6 mb-0">
                                <label class="font-weight-bold">{{ $isEdit ? 'Password Baru' : 'Password' }} {{ $isEdit ? '' : '*' }}</label>
                                <input type="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }} minlength="4"
                                       placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
                        <div class="text-muted font-size-sm py-2">Pastikan peran sistem dan relasi client sudah sesuai.</div>
                        <button class="btn btn-dark font-weight-bolder">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kontak' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
