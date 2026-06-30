@extends('layouts.app')

@section('title', $isEdit ? 'Edit Permission' : 'Tambah Permission')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap"><div class="card-title"><h3 class="card-label font-weight-bolder text-dark">{{ $isEdit ? 'EDIT PERMISSION' : 'TAMBAH PERMISSION' }}</h3></div><div class="card-toolbar"><a href="{{ route('permissions.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali</a></div></div>
        <form method="POST" action="{{ $isEdit ? route('permissions.update', $permission->id) : route('permissions.store') }}" id="permission-form">@csrf
            <div class="card-body">
                @php
                    $selectedRoles = collect(old('role_ids', $permission->roles->pluck('id')->all() ?? []))
                        ->map(fn ($id) => (int) $id)
                        ->all();
                    $availableRoles = $roles->reject(fn ($role) => in_array($role->id, $selectedRoles))->values();
                    $assignedRoles = $roles->filter(fn ($role) => in_array($role->id, $selectedRoles))->values();
                @endphp
                <div class="row">
                    <div class="col-md-6 form-group"><label class="font-weight-bold">Kode</label><input type="text" name="code" value="{{ old('code', $permission->code) }}" class="form-control" required></div>
                    <div class="col-md-6 form-group"><label class="font-weight-bold">Nama</label><input type="text" name="name" value="{{ old('name', $permission->name) }}" class="form-control" required></div>
                    <div class="col-md-12 form-group">
                        <label class="font-weight-bold">Roles</label>
                        <div class="permission-transfer">
                            <div class="permission-transfer__panel">
                                <div class="permission-transfer__label">Role Tersedia</div>
                                <select id="available-roles" class="form-control permission-transfer__select" multiple size="12">
                                    @foreach($availableRoles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }} ({{ $role->code }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-2">Klik item lalu pindahkan ke panel kanan.</small>
                            </div>
                            <div class="permission-transfer__actions">
                                <button type="button" class="btn btn-light-primary permission-transfer__button" data-transfer="add" aria-label="Tambah role">
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                                <button type="button" class="btn btn-light-primary permission-transfer__button" data-transfer="remove" aria-label="Hapus role">
                                    <i class="bi bi-chevron-left"></i>
                                </button>
                            </div>
                            <div class="permission-transfer__panel">
                                <div class="permission-transfer__label">Role Dipilih</div>
                                <select id="selected-roles" name="role_ids[]" class="form-control permission-transfer__select" multiple size="12">
                                    @foreach($assignedRoles as $role)
                                        <option value="{{ $role->id }}" selected>{{ $role->name }} ({{ $role->code }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-2">Semua role di kanan akan mendapat permission ini.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap"><div class="text-muted font-size-sm py-2">Permission adalah kemampuan akses yang nanti ditempel ke role dan dipakai menu/fitur.</div><button class="btn btn-dark font-weight-bolder">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Permission' }}</button></div>
        </form>
    </div>
@endsection

@section('scripts')
    @parent
    <script>
        (function () {
            const form = document.getElementById('permission-form');
            const availableRoles = document.getElementById('available-roles');
            const selectedRoles = document.getElementById('selected-roles');

            if (!form || !availableRoles || !selectedRoles) {
                return;
            }

            const moveOptions = (source, target) => {
                Array.from(source.selectedOptions).forEach((option) => {
                    option.selected = false;
                    target.appendChild(option);
                });
            };

            document.querySelectorAll('[data-transfer="add"]').forEach((button) => {
                button.addEventListener('click', function () {
                    moveOptions(availableRoles, selectedRoles);
                });
            });

            document.querySelectorAll('[data-transfer="remove"]').forEach((button) => {
                button.addEventListener('click', function () {
                    moveOptions(selectedRoles, availableRoles);
                });
            });

            availableRoles.addEventListener('dblclick', function () {
                moveOptions(availableRoles, selectedRoles);
            });

            selectedRoles.addEventListener('dblclick', function () {
                moveOptions(selectedRoles, availableRoles);
            });

            form.addEventListener('submit', function () {
                Array.from(selectedRoles.options).forEach((option) => {
                    option.selected = true;
                });
            });
        })();
    </script>
@endsection
