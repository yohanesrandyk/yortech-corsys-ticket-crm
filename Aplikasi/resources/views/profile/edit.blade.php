@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-body p-lg-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="rounded overflow-hidden h-100 position-relative" style="min-height:280px">
                    <img src="{{ $ticketUser->avatar ?: 'data:image/svg+xml;charset=UTF-8,'.rawurlencode('<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 120 120\"><rect width=\"120\" height=\"120\" rx=\"60\" fill=\"#dbeafe\"/><circle cx=\"60\" cy=\"44\" r=\"22\" fill=\"#93c5fd\"/><path d=\"M25 102c7-18 23-28 35-28s28 10 35 28\" fill=\"#93c5fd\"/></svg>') }}" alt="{{ $ticketUser->nama }}"
                         style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
                    <div class="position-absolute w-100 p-5" style="bottom:0;background:linear-gradient(transparent,rgba(0,0,0,.65))">
                        <h3 class="text-white font-size-h4 font-weight-bolder mb-1">{{ $ticketUser->nama }}</h3>
                        <div class="text-white font-size-sm mb-3" style="opacity:.8">{{ $ticketUser->email }}</div>
                        <span class="label label-primary label-inline font-weight-bolder">{{ $ticketUser->roleLabel() }}</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="mb-5">
                    <div class="text-uppercase text-muted font-size-sm font-weight-bolder mb-1">Account</div>
                    <h2 class="font-size-h3 font-weight-bolder text-dark mb-0">Perbarui profil pengguna</h2>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold">Nama</label>
                                <input type="text" name="nama" value="{{ old('nama', $ticketUser->nama) }}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold">No. HP</label>
                                <input type="text" name="nohp" value="{{ old('nohp', $ticketUser->nohp) }}" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Email</label>
                        <input type="email" name="email" value="{{ old('email', $ticketUser->email) }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Foto Avatar</label>
                        <input type="file" name="gambar" class="form-control">
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="remove_avatar" value="1" id="remove_avatar">
                            <label class="form-check-label" for="remove_avatar">Hapus avatar saat ini</label>
                        </div>
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label class="font-weight-bold">Password Saat Ini</label>
                        <input type="password" name="password" class="form-control" placeholder="Wajib untuk menyimpan perubahan">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold">Password Baru</label>
                                <input type="password" name="new_password" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="mt-5">
                        <button type="submit" class="btn btn-primary font-weight-bolder">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div></div>
@endsection
