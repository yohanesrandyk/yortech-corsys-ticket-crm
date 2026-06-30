@extends('layouts.app')

@section('title', 'Login')

@section('styles')
<style>
    .auth-left{background:linear-gradient(145deg,#1a56db 0%,#0f3460 100%);position:relative;overflow:hidden}
    .auth-left::before{content:'';position:absolute;width:360px;height:360px;border-radius:50%;background:rgba(255,255,255,.06);top:-80px;right:-80px}
    .auth-left::after{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.04);bottom:60px;left:-60px}
    .auth-brand-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.18);border-radius:50px;padding:6px 16px;margin-bottom:2rem}
    .auth-divider{height:3px;width:36px;background:#1a56db;border-radius:4px;margin:0 auto 1.25rem}
    .auth-card{box-shadow:0 8px 40px rgba(0,0,0,.09)}
</style>
@endsection

@section('content')
    <div class="d-flex flex-column flex-lg-row min-vh-100">

        {{-- Left Panel --}}
        <div class="auth-left d-flex flex-column w-xl-550px p-12 p-lg-16">
            <div class="position-relative" style="z-index:1">
                <div class="auth-brand-tag text-white fw-semibold fs-8 text-uppercase">
                    <i class="bi bi-ticket-perforated"></i>
                    CorSys Ticket
                </div>

                <h2 class="text-white fw-bolder fs-1 mb-3">
                    Support Desk &amp;<br>CRM Workspace
                </h2>

                <p class="text-white-50 fs-6 mb-10">
                    Satu portal untuk kelola ticket support,<br>
                    monitor progres, dan simpan riwayat layanan.
                </p>

                <div class="d-flex flex-column">
                    @foreach([
                        ['bi-lightning-charge','Penugasan Cepat','Distribusi ticket ke teknisi yang tepat'],
                        ['bi-clock-history','Riwayat Lengkap','Semua percakapan & perubahan tercatat'],
                        ['bi-bar-chart-line','Laporan Real-time','Pantau SLA dan performa tim support'],
                    ] as [$icon,$title,$desc])
                    <div class="d-flex align-items-start mb-5">
                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle mr-4"
                             style="width:36px;height:36px;background:rgba(255,255,255,.12)">
                            <i class="bi {{ $icon }} text-white fs-6"></i>
                        </div>
                        <div>
                            <div class="text-white fw-semibold fs-6">{{ $title }}</div>
                            <div class="text-white-50 fs-7">{{ $desc }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center bg-light p-8 p-lg-12">

            <div class="w-100" style="max-width:420px">

                @if(session('ticket_success'))
                <div class="alert alert-custom alert-light-success d-flex align-items-center border-0 rounded mb-6 p-4">
                    <i class="bi bi-check-circle-fill text-success mr-3"></i>
                    <span class="fs-6">{{ session('ticket_success') }}</span>
                </div>
                @endif

                @if(session('ticket_error') || $errors->any())
                <div class="alert alert-custom alert-light-danger d-flex align-items-center border-0 rounded mb-6 p-4">
                    <i class="bi bi-exclamation-circle-fill text-danger mr-3"></i>
                    <span class="fs-6">{{ session('ticket_error') ?: $errors->first() }}</span>
                </div>
                @endif

                {{-- Login Form --}}
                <div id="ticket-login-form">
                    <div class="auth-card bg-white rounded p-10">
                        <div class="text-center mb-6">
                            <div class="auth-divider"></div>
                            <h4 class="fw-bolder text-dark fs-3 mb-1">Selamat Datang</h4>
                            <p class="text-muted fs-6 mb-0">Masuk ke akun CorSys Ticket Anda</p>
                        </div>

                        <form action="{{ route('ticket.login.submit') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark fs-6 mb-1">Email atau Username</label>
                                <div class="input-icon">
                                    <input type="text" name="login" value="{{ old('login') }}" autocomplete="off"
                                           class="form-control form-control-solid"
                                           placeholder="nama@perusahaan.com atau username">
                                    <span><i class="bi bi-person icon-md"></i></span>
                                </div>
                            </div>

                            <div class="mb-7">
                                <label class="form-label fw-semibold text-dark fs-6 mb-1">Password</label>
                                <div class="input-icon">
                                    <input type="password" name="password" autocomplete="off"
                                           class="form-control form-control-solid"
                                           placeholder="Masukkan password">
                                    <span><i class="bi bi-lock icon-md"></i></span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-lg btn-primary w-100 fw-semibold">
                                Masuk ke Ticket Desk
                            </button>
                        </form>
                    </div>

                    <p class="text-center text-muted fs-6 mt-5 mb-0">
                        Belum punya akun?
                        <a href="#" class="fw-semibold text-primary text-decoration-none ml-1"
                           onclick="toggleAuthPanel('register'); return false;">Daftar sekarang</a>
                    </p>
                </div>

                {{-- Register Form --}}
                <div id="ticket-register-form" class="d-none">
                    <div class="auth-card bg-white rounded p-10">
                        <div class="text-center mb-6">
                            <div class="auth-divider"></div>
                            <h4 class="fw-bolder text-dark fs-3 mb-1">Buat Akun Client</h4>
                            <p class="text-muted fs-6 mb-0">Daftarkan diri untuk mulai membuat ticket</p>
                        </div>

                        <form action="{{ route('ticket.register') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark fs-6 mb-1">Nama Lengkap</label>
                                <div class="input-icon">
                                    <input type="text" name="nama" value="{{ old('nama') }}"
                                           class="form-control form-control-solid" placeholder="Nama lengkap">
                                    <span><i class="bi bi-person icon-md"></i></span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark fs-6 mb-1">Email</label>
                                <div class="input-icon">
                                    <input type="email" name="email" value="{{ old('email') }}"
                                           class="form-control form-control-solid" placeholder="Email aktif">
                                    <span><i class="bi bi-envelope icon-md"></i></span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark fs-6 mb-1">No. Handphone</label>
                                <div class="input-icon">
                                    <input type="text" name="nohp" value="{{ old('nohp') }}"
                                           class="form-control form-control-solid" placeholder="No. WhatsApp / HP">
                                    <span><i class="bi bi-phone icon-md"></i></span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark fs-6 mb-1">Password</label>
                                <div class="input-icon">
                                    <input type="password" name="password"
                                           class="form-control form-control-solid" placeholder="Password">
                                    <span><i class="bi bi-lock icon-md"></i></span>
                                </div>
                            </div>

                            <div class="mb-7">
                                <label class="form-label fw-semibold text-dark fs-6 mb-1">Konfirmasi Password</label>
                                <div class="input-icon">
                                    <input type="password" name="password_confirm"
                                           class="form-control form-control-solid" placeholder="Ulangi password">
                                    <span><i class="bi bi-shield-lock icon-md"></i></span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-lg btn-primary w-100 fw-semibold">
                                Daftarkan Akun
                            </button>
                        </form>
                    </div>

                    <p class="text-center text-muted fs-6 mt-5 mb-0">
                        Sudah punya akun?
                        <a href="#" class="fw-semibold text-primary text-decoration-none"
                           onclick="toggleAuthPanel('login'); return false;">Kembali ke login</a>
                    </p>
                </div>

                <div class="text-center text-gray-500 fs-8 mt-8">
                    Ticket Management &nbsp;·&nbsp; Client Support &nbsp;·&nbsp; Project Tracking
                </div>
            </div>
        </div>
    </div>
@endsection
