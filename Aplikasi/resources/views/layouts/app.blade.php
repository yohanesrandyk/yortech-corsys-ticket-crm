<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Dashboard') - CorSys Ticket</title>
    <meta name="description"
        content="Portal ticketing CorSys berbasis Laravel untuk support issue, project tracking, dan approval workflow.">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700">
    <link href="{{ asset('themes/metronic/theme/html/demo1/dist/assets/plugins/global/plugins.bundle1ff3.css') }}"
        rel="stylesheet" type="text/css">
    <link href="{{ asset('themes/metronic/theme/html/demo1/dist/assets/css/style.bundle1ff3.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ asset('themes/metronic/theme/html/demo1/dist/assets/css/themes/layout/header/base/light1ff3.css') }}"
        rel="stylesheet" type="text/css">
    <link href="{{ asset('themes/metronic/theme/html/demo1/dist/assets/css/themes/layout/header/menu/light1ff3.css') }}"
        rel="stylesheet" type="text/css">
    <link href="{{ asset('themes/metronic/theme/html/demo1/dist/assets/css/themes/layout/brand/dark1ff3.css') }}"
        rel="stylesheet" type="text/css">
    <link href="{{ asset('themes/metronic/theme/html/demo1/dist/assets/css/themes/layout/aside/dark1ff3.css') }}"
        rel="stylesheet" type="text/css">
    <link href="{{ asset('themes/metronic/theme/html/demo1/dist/assets/plugins/custom/datatables/datatables.bundle1ff3.css') }}"
        rel="stylesheet" type="text/css">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @yield('styles')
</head>
@php
    $user = $ticketUser ?? null;
    $pageTitle = trim($__env->yieldContent('title')) ?: 'Dashboard';
    $workspaceTitle = $user?->workspaceLabel() ?: 'Support Workspace';
    $blankAvatar = 'data:image/svg+xml;charset=UTF-8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120"><rect width="120" height="120" rx="18" fill="#dfe6f1"/><circle cx="60" cy="44" r="22" fill="#8d98b3"/><path d="M25 102c7-18 23-28 35-28s28 10 35 28" fill="#8d98b3"/></svg>');
    $sidebarMenu = collect($sidebarMenu ?? []);
    $ticketQuickLinks = collect($ticketQuickLinks ?? []);
@endphp

<body id="kt_body"
    class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
    @if($user)
        <div id="kt_header_mobile" class="header-mobile align-items-center header-mobile-fixed bg-white">
            <a href="{{ route('dashboard') }}" class="brand-logo text-decoration-none">
                <span class="font-weight-bolder font-size-h5 text-dark">CorSys Ticket</span>
            </a>
            <div class="d-flex align-items-center">
                <button class="btn p-0 burger-icon burger-icon-left" id="kt_aside_mobile_toggle"><span></span></button>
            </div>
        </div>

        <div class="d-flex flex-column flex-root">
            <div class="d-flex flex-row flex-column-fluid page">
                <div class="aside aside-left aside-fixed d-flex flex-column flex-row-auto" id="kt_aside">
                    <div class="brand flex-column-auto" id="kt_brand">
                        <a href="{{ route('dashboard') }}" class="brand-logo text-decoration-none">
                            <span class="font-weight-bolder font-size-h5 ml-3" style="color:#173153;">CorSys Ticket</span>
                        </a>
                        <button class="brand-toggle btn btn-sm px-0" id="kt_aside_toggle">
                            <span class="svg-icon svg-icon-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <path opacity="0.5"
                                        d="M14.2657 11.4343L18.45 7.25C18.8642 6.83579 18.8642 6.16421 18.45 5.75C18.0358 5.33579 17.3642 5.33579 16.95 5.75L11.4071 11.2929C11.0166 11.6834 11.0166 12.3166 11.4071 12.7071L16.95 18.25C17.3642 18.6642 18.0358 18.6642 18.45 18.25C18.8642 17.8358 18.8642 17.1642 18.45 16.75L14.2657 12.5657C13.9533 12.2533 13.9533 11.7467 14.2657 11.4343Z"
                                        fill="#173153" />
                                    <path
                                        d="M8.2657 11.4343L12.45 7.25C12.8642 6.83579 12.8642 6.16421 12.45 5.75C12.0358 5.33579 11.3642 5.33579 10.95 5.75L5.40712 11.2929C5.01659 11.6834 5.01659 12.3166 5.40712 12.7071L10.95 18.25C11.3642 18.6642 12.0358 18.6642 12.45 18.25C12.8642 17.8358 12.8642 17.1642 12.45 16.75L8.2657 12.5657C7.95328 12.2533 7.95328 11.7467 8.2657 11.4343Z"
                                        fill="#173153" />
                                </svg>
                            </span>
                        </button>
                    </div>

                    <div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">
                        <div id="kt_aside_menu" class="aside-menu my-4" data-menu-vertical="1" data-menu-scroll="1"
                            data-menu-dropdown-timeout="500">
                            <ul class="menu-nav">
                                @foreach($sidebarMenu as $menu)
                                    @if($menu['route_name'])
                                        <li class="menu-item {{ $menu['is_active'] ? 'menu-item-active' : '' }}">
                                            <a href="{{ $menu['url'] }}" class="menu-link">
                                                <span class="svg-icon menu-icon"><i class="{{ $menu['icon'] }} fs-2"></i></span>
                                                <span class="menu-text">{{ $menu['name'] }}</span>
                                                @if($menu['badge'])
                                                    <span class="menu-label"><span class="label label-rounded label-{{ $menu['badge']['class'] }}">{{ $menu['badge']['value'] }}</span></span>
                                                @endif
                                            </a>
                                        </li>
                                    @else
                                        <li class="menu-section">
                                            <h4 class="menu-text">{{ $menu['name'] }}</h4>
                                            <i class="menu-icon bi bi-three-dots"></i>
                                        </li>
                                        @foreach($menu['children'] as $child)
                                            <li class="menu-item {{ $child['is_active'] ? 'menu-item-active' : '' }}">
                                                <a href="{{ $child['url'] }}" class="menu-link">
                                                    <span class="svg-icon menu-icon"><i class="{{ $child['icon'] }} fs-2"></i></span>
                                                    <span class="menu-text">{{ $child['name'] }}</span>
                                                    @if($child['badge'])
                                                        <span class="menu-label"><span class="label label-rounded label-{{ $child['badge']['class'] }}">{{ $child['badge']['value'] }}</span></span>
                                                    @endif
                                                </a>
                                            </li>
                                        @endforeach
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-row-fluid wrapper" id="kt_wrapper">
                    <div id="kt_header" class="header header-fixed">
                        <div class="container-fluid d-flex align-items-stretch justify-content-between">
                            <div class="d-flex align-items-stretch mr-2">
                                <div class="header-menu-wrapper header-menu-wrapper-left d-flex align-items-center">
                                    <div class="mb-4">
                                        <button class="btn btn-sm custom-workspace-btn">
                                            <i class="bi bi-building mr-2"></i>{{ $workspaceTitle }}
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="topbar">
                                <div class="topbar-item">
                                    <div class="btn btn-clean d-flex align-items-center" id="kt_quick_user_toggle">
                                        <div class="symbol symbol-40 symbol-circle symbol-light-success">
                                            <img src="{{ $user->avatar ?: $blankAvatar }}" alt="{{ $user->nama }}">
                                        </div>
                                        <div class="text-left ml-3">
                                            <div class="font-weight-bolder text-dark">{{ $user->nama }}</div>
                                            <div class="text-muted font-size-sm">{{ $user->roleLabel() }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
                        <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
                            <div
                                class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                                <div class="d-flex align-items-center flex-wrap mr-2">
                                    <h4 class="text-dark font-weight-bolder mb-0 mr-5">{{ $pageTitle }}</h4>
                                    <div class="subheader-separator subheader-separator-ver mr-4 bg-gray-200"></div>
                                    <span class="text-muted font-weight-bold mr-4">{{ $user->roleLabel() }}</span>
                                    <span class="custom-page-chip">Support Workspace</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column-fluid">
                            <div class="container-fluid py-6">
                                @if(session('ticket_success'))
                                    <div class="alert alert-custom alert-light-success fade show mb-8" role="alert">
                                        <div class="alert-icon"><i class="flaticon2-check-mark text-success"></i></div>
                                        <div class="alert-text">{{ session('ticket_success') }}</div>
                                    </div>
                                @endif

                                @if(session('ticket_error') || $errors->any())
                                    <div class="alert alert-custom alert-light-danger fade show mb-8" role="alert">
                                        <div class="alert-icon"><i class="flaticon-warning text-dark"></i></div>
                                        <div class="alert-text">{{ session('ticket_error') ?: $errors->first() }}</div>
                                    </div>
                                @endif

                                @yield('content')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="kt_quick_user" class="offcanvas offcanvas-right p-10">
            <div class="offcanvas-header d-flex align-items-center justify-content-between pb-5">
                <h3 class="font-weight-bold m-0">User Profile</h3>
                <a href="#" class="btn btn-xs btn-icon btn-light btn-hover-primary" id="kt_quick_user_close">
                    <i class="ki ki-close icon-xs text-muted"></i>
                </a>
            </div>

            <div class="offcanvas-content pr-5 mr-n5">
                <div class="d-flex align-items-center mt-5">
                    <div class="symbol symbol-100 mr-5">
                        <img src="{{ $user->avatar ?: $blankAvatar }}" alt="{{ $user->nama }}">
                    </div>
                    <div class="d-flex flex-column">
                        <span class="font-weight-bolder font-size-h5 text-dark">{{ $user->nama }}</span>
                        <div class="text-muted mt-1">{{ $user->roleLabel() }}</div>
                        <div class="navi mt-2">
                            <span class="navi-item">
                                <span class="navi-link p-0 pb-2">
                                    <span class="navi-icon mr-1"><i class="flaticon2-email text-success"></i></span>
                                    <span class="navi-text text-muted text-hover-primary">{{ $user->email }}</span>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="separator separator-dashed my-7"></div>

                <div class="navi navi-spacer-x-0 p-0">
                    <a href="{{ route('profile') }}" class="navi-item">
                        <div class="navi-link">
                            <div class="symbol symbol-40 bg-light mr-3">
                                <div class="symbol-label"><i class="bi bi-person text-primary"></i></div>
                            </div>
                            <div class="navi-text">
                                <div class="font-weight-bold">My Profile</div>
                                <div class="text-muted">Kelola data akun dan informasi profil</div>
                            </div>
                        </div>
                    </a>

                    @foreach($ticketQuickLinks as $link)
                        <a href="{{ $link['url'] }}" class="navi-item">
                            <div class="navi-link">
                                <div class="symbol symbol-40 bg-light-{{ $link['badge']['class'] ?? 'secondary' }} mr-3">
                                    <div class="symbol-label">
                                        <i class="{{ $link['icon'] ?? 'bi bi-ticket-perforated' }} text-{{ $link['badge']['class'] ?? 'secondary' }}"></i>
                                    </div>
                                </div>
                                <div class="navi-text">
                                    <div class="font-weight-bold">{{ $link['name'] }}</div>
                                    <div class="text-muted">Buka antrean terkait ticket</div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="separator separator-dashed my-7"></div>

                <form action="{{ route('ticket.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-dark font-weight-bolder btn-block">Logout</button>
                </form>
            </div>
        </div>
    @else
        @yield('content')
    @endif

    <script>
        var KTAppSettings = {
            breakpoints: { sm: 576, md: 768, lg: 992, xl: 1200, xxl: 1400 },
            colors: {
                theme: {
                    base: { white: "#ffffff", primary: "#3699FF", secondary: "#E5EAEE", success: "#1BC5BD", info: "#8950FC", warning: "#FFA800", danger: "#F64E60", light: "#E4E6EF", dark: "#181C32" },
                    light: { white: "#ffffff", primary: "#E1F0FF", secondary: "#EBEDF3", success: "#C9F7F5", info: "#EEE5FF", warning: "#FFF4DE", danger: "#FFE2E5", light: "#F3F6F9", dark: "#D6D6E0" },
                    inverse: { white: "#ffffff", primary: "#ffffff", secondary: "#3F4254", success: "#ffffff", info: "#ffffff", warning: "#ffffff", danger: "#ffffff", light: "#464E5F", dark: "#ffffff" }
                },
                gray: { "gray-100": "#F3F6F9", "gray-200": "#EBEDF3", "gray-300": "#E4E6EF", "gray-400": "#D1D3E0", "gray-500": "#B5B5C3", "gray-600": "#7E8299", "gray-700": "#5E6278", "gray-800": "#3F4254", "gray-900": "#181C32" }
            },
            "font-family": "Poppins"
        };

        window.toggleAuthPanel = function (target) {
            var login = document.getElementById('ticket-login-form');
            var register = document.getElementById('ticket-register-form');

            if (!login || !register) {
                return;
            }

            login.classList.toggle('d-none', target !== 'login');
            register.classList.toggle('d-none', target !== 'register');
        };
    </script>
    <script
        src="{{ asset('themes/metronic/theme/html/demo1/dist/assets/plugins/global/plugins.bundle1ff3.js') }}"></script>
    <script src="{{ asset('themes/metronic/theme/html/demo1/dist/assets/js/scripts.bundle1ff3.js') }}"></script>
    <script
        src="{{ asset('themes/metronic/theme/html/demo1/dist/assets/plugins/custom/datatables/datatables.bundle1ff3.js') }}"></script>
    <script>
        (function () {
            function initMetronicDatatables() {
                if (!window.jQuery || !jQuery.fn || !jQuery.fn.DataTable) {
                    return;
                }

                jQuery('.js-metronic-datatable').each(function () {
                    var $table = jQuery(this);

                    if (jQuery.fn.DataTable.isDataTable(this)) {
                        return;
                    }

                    var ordering = $table.data('ordering');
                    var paging = $table.data('paging');
                    var searching = $table.data('searching');
                    var info = $table.data('info');
                    var pageLength = parseInt($table.data('page-length') || 10, 10);

                    $table.DataTable({
                        responsive: true,
                        pageLength: pageLength,
                        lengthChange: true,
                        autoWidth: false,
                        ordering: ordering !== false,
                        paging: paging !== false,
                        searching: searching !== false,
                        info: info !== false,
                        language: {
                            search: "Cari:",
                            lengthMenu: "Tampilkan _MENU_",
                            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                            infoEmpty: "Tidak ada data",
                            zeroRecords: "Data tidak ditemukan",
                            paginate: {
                                first: "Awal",
                                last: "Akhir",
                                next: "Berikutnya",
                                previous: "Sebelumnya"
                            }
                        }
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initMetronicDatatables);
            } else {
                initMetronicDatatables();
            }
        })();
    </script>
    @yield('scripts')
</body>

</html>
