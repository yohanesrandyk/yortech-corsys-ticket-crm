@extends('layouts.app')

@section('title', 'Panduan Telegram Bot')

@section('content')
@php
    $role       = $ticketUser->primaryRoleCode();
    $isClient   = in_array($role, [\App\Models\User::ROLE_CLIENT, \App\Models\User::ROLE_SUPER_CLIENT]);
    $isEngineer = $role === \App\Models\User::ROLE_ENGINEER;
    $botUrl     = $botUsername ? 'https://t.me/' . ltrim($botUsername, '@') : null;
@endphp

{{-- Hero --}}
<div class="card card-custom gutter-b custom-intro">
    <div class="card-body py-8 px-7">
        <div class="d-flex align-items-center">
            <div class="symbol symbol-60 symbol-light mr-5 flex-shrink-0">
                <span class="symbol-label" style="background:rgba(255,255,255,.12)">
                    <i class="bi bi-telegram text-white" style="font-size:1.8rem"></i>
                </span>
            </div>
            <div class="flex-grow-1">
                <h3 class="text-white font-weight-bolder font-size-h3 mb-1">Telegram Bot — CorSys Ticket</h3>
                <div class="text-white font-size-sm mb-3" style="opacity:.75">
                    Terima notifikasi, buat ticket, dan kelola status langsung dari Telegram.
                </div>
                @if($isLinked)
                    <span class="custom-pill text-white">
                        <i class="bi bi-check-circle-fill mr-2" style="color:#4ade80"></i>
                        Akun Telegram Anda sudah terhubung
                    </span>
                @else
                    <span class="custom-pill text-white">
                        <i class="bi bi-exclamation-circle mr-2" style="color:#fbbf24"></i>
                        Belum terhubung — ikuti panduan di bawah
                    </span>
                @endif
            </div>
            @if($botUrl)
                <a href="{{ $botUrl }}" target="_blank" class="btn btn-light font-weight-bolder ml-4 flex-shrink-0">
                    <i class="bi bi-telegram mr-2"></i>Buka Bot
                </a>
            @endif
        </div>
    </div>
</div>

<div class="row">
    {{-- LEFT: How to connect --}}
    <div class="col-lg-5">
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label font-weight-bolder">
                        <i class="bi bi-link-45deg mr-2 text-primary"></i>Cara Menghubungkan Akun
                    </h3>
                </div>
            </div>
            <div class="card-body">
                @if($isLinked)
                    <div class="alert alert-custom alert-light-success mb-5">
                        <div class="alert-icon"><i class="bi bi-check-circle-fill text-success"></i></div>
                        <div class="alert-text font-weight-bold">Akun Anda sudah terhubung ke Telegram.</div>
                    </div>
                    <p class="text-muted font-size-sm mb-5">
                        Untuk memutus koneksi, kirim perintah berikut ke bot:
                    </p>
                    <div class="bg-body-tertiary rounded-4 p-4 mb-4">
                        <code class="font-size-sm">/unlink</code>
                    </div>
                @else
                    <div class="d-flex align-items-start mb-5">
                        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 mr-4"
                             style="width:32px;height:32px;background:var(--custom-navy);color:#fff;font-weight:700;font-size:.85rem">1</div>
                        <div>
                            <div class="font-weight-bolder text-dark mb-1">Buka Telegram Bot</div>
                            <div class="text-muted font-size-sm mb-2">Cari bot CorSys Ticket di Telegram atau klik tombol di bawah.</div>
                            @if($botUrl)
                                <a href="{{ $botUrl }}" target="_blank" class="btn btn-primary btn-sm font-weight-bolder">
                                    <i class="bi bi-telegram mr-1"></i>t.me/{{ ltrim($botUsername, '@') }}
                                </a>
                            @else
                                <span class="text-muted font-size-sm">Hubungi admin untuk mendapatkan link bot.</span>
                            @endif
                        </div>
                    </div>

                    <div class="separator separator-dashed my-4"></div>

                    <div class="d-flex align-items-start mb-5">
                        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 mr-4"
                             style="width:32px;height:32px;background:var(--custom-navy);color:#fff;font-weight:700;font-size:.85rem">2</div>
                        <div>
                            <div class="font-weight-bolder text-dark mb-1">Kirim perintah /start</div>
                            <div class="text-muted font-size-sm">Tekan tombol <strong>Start</strong> atau ketik <code>/start</code> di chat bot.</div>
                        </div>
                    </div>

                    <div class="separator separator-dashed my-4"></div>

                    <div class="d-flex align-items-start">
                        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 mr-4"
                             style="width:32px;height:32px;background:var(--custom-navy);color:#fff;font-weight:700;font-size:.85rem">3</div>
                        <div>
                            <div class="font-weight-bolder text-dark mb-1">Hubungkan dengan email dan password Anda</div>
                            <div class="text-muted font-size-sm mb-2">Kirim perintah berikut menggunakan email dan password akun sistem:</div>
                            <div class="bg-body-tertiary rounded-4 p-3">
                                <code class="font-size-sm">/link {{ $ticketUser->email }} [password]</code>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- RIGHT: Commands & Notifications --}}
    <div class="col-lg-7">
        {{-- Commands --}}
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label font-weight-bolder">
                        <i class="bi bi-terminal mr-2 text-dark"></i>Perintah Bot
                    </h3>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-separate table-vertical-center mb-0">
                    <thead>
                        <tr>
                            <th style="width:40%">Perintah</th>
                            <th>Fungsi</th>
                            <th class="text-center">Untuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            ['/start',       'Memulai bot dan melihat daftar perintah',               'Semua',    'primary'],
                            ['/link [email] [password]','Menghubungkan akun Telegram dengan verifikasi email dan password', 'Semua', 'primary'],
                            ['/unlink',      'Memutus koneksi Telegram dari akun sistem',              'Semua',    'primary'],
                            ['/newticket',   'Membuat ticket baru melalui wizard percakapan',          'Client',   'info'],
                            ['/status',      'Cek status ticket terakhir yang dibuat',                 'Client',   'info'],
                            ['/cancel',      'Membatalkan proses wizard yang sedang berjalan',         'Semua',    'secondary'],
                        ] as [$cmd, $desc, $who, $color])
                        @if(
                            $who === 'Semua' ||
                            ($who === 'Client' && $isClient) ||
                            ($who === 'Engineer' && $isEngineer) ||
                            (!$isClient && !$isEngineer)
                        )
                        <tr>
                            <td><code class="font-weight-bolder">{{ $cmd }}</code></td>
                            <td class="text-muted font-size-sm">{{ $desc }}</td>
                            <td class="text-center">
                                <span class="label label-light-{{ $color }} label-inline font-weight-bolder">{{ $who }}</span>
                            </td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Notifications --}}
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label font-weight-bolder">
                        <i class="bi bi-bell mr-2 text-warning"></i>Notifikasi Otomatis
                    </h3>
                </div>
            </div>
            <div class="card-body">
                @php
                    $notifications = [];
                    if ($isClient) {
                        $notifications = [
                            ['success', 'bi-check-circle-fill', 'Ticket Selesai Dikerjakan', 'Bot mengirim pesan saat engineer menandai ticket Done IT, dilengkapi tombol Tutup Ticket dan Re-handle.'],
                            ['primary', 'bi-star-fill',         'Prompt Rating',             'Setelah menutup ticket, bot meminta penilaian layanan 1–5 bintang.'],
                        ];
                    } elseif ($isEngineer) {
                        $notifications = [];
                    } else {
                        $notifications = [
                            ['success', 'bi-check-circle-fill', 'Ticket Selesai Dikerjakan', 'Client menerima notifikasi saat engineer menandai ticket Done IT, dilengkapi tombol Tutup Ticket dan Re-handle.'],
                            ['primary', 'bi-star-fill',         'Rating Diterima',           'Client diminta memberi rating 1–5 bintang setelah menutup ticket.'],
                        ];
                    }
                @endphp

                @if(empty($notifications))
                    <div class="text-muted font-size-sm">Belum ada notifikasi otomatis untuk peran Anda saat ini.</div>
                @else
                <div class="vstack gap-3">
                    @foreach($notifications as [$color, $icon, $title, $desc])
                        <div class="card card-custom bg-light-{{ $color }} mb-0" style="border-radius:.65rem">
                            <div class="card-body py-4 px-5 d-flex align-items-start">
                                <div class="symbol symbol-40 symbol-light-{{ $color }} mr-4 flex-shrink-0">
                                    <span class="symbol-label">
                                        <i class="bi {{ $icon }} text-{{ $color }}"></i>
                                    </span>
                                </div>
                                <div>
                                    <div class="font-weight-bolder text-dark mb-1">{{ $title }}</div>
                                    <div class="text-muted font-size-sm">{{ $desc }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
