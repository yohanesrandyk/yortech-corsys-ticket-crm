@extends('layouts.app')

@section('title', $isEdit ? 'Edit Module' : 'Tambah Module')

@section('content')
    <div class="row">
        <div class="col-xl-4"><div class="card card-custom gutter-b"><div class="card-body"><div class="font-size-h4 font-weight-bolder text-dark mb-3">Panduan Module</div><div class="text-muted mb-5">Module digunakan untuk mengelompokkan issue berdasarkan area fitur sistem.</div><div class="d-flex align-items-start"><span class="symbol symbol-40  mr-3"><span class="symbol-label"><i class="bi bi-boxes text-dark"></i></span></span><div><div class="font-weight-bolder text-dark">Nama Module</div><div class="text-muted font-size-sm">Gunakan nama yang mewakili area fitur, misalnya: Tabungan, Laporan, atau API.</div></div></div></div></div></div>
        <div class="col-xl-8"><div class="card card-custom gutter-b"><div class="card-header flex-wrap"><div class="card-title"><h3 class="card-label font-weight-bolder text-dark">{{ $isEdit ? 'EDIT MODULE' : 'TAMBAH MODULE' }}</h3></div><div class="card-toolbar"><a href="{{ route('modules.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali</a></div></div><form method="POST" action="{{ $isEdit ? route('modules.update', $module->modulid) : route('modules.store') }}">@csrf
            <div class="card-body">
                <div class="form-group mb-0"><label class="font-weight-bold">Nama Module</label><input type="text" name="modul_name" value="{{ old('modul_name', $module->modul_name) }}" class="form-control" required></div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap"><div class="text-muted font-size-sm py-2">Module akan tersedia di semua project saat membuat ticket.</div><button class="btn btn-dark font-weight-bolder">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Module' }}</button></div>
        </form></div></div>
    </div>
@endsection
