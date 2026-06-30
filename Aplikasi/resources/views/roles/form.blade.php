@extends('layouts.app')

@section('title', $isEdit ? 'Edit Role' : 'Tambah Role')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap"><div class="card-title"><h3 class="card-label font-weight-bolder text-dark">{{ $isEdit ? 'EDIT ROLE' : 'TAMBAH ROLE' }}</h3></div><div class="card-toolbar"><a href="{{ route('roles.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali</a></div></div>
        <form method="POST" action="{{ $isEdit ? route('roles.update', $role->id) : route('roles.store') }}" id="role-form">@csrf
            <div class="card-body">
                @php
                    $selectedPermissions = collect(old('permission_ids', $role->permissions->pluck('id')->all() ?? []))
                        ->map(fn ($id) => (int) $id)
                        ->all();
                    $availablePermissions = $permissions->reject(fn ($permission) => in_array($permission->id, $selectedPermissions))->values();
                    $assignedPermissions = $permissions->filter(fn ($permission) => in_array($permission->id, $selectedPermissions))->values();
                @endphp
                <div class="row">
                    <div class="col-md-6 form-group"><label class="font-weight-bold">Kode</label><input type="text" name="code" value="{{ old('code', $role->code) }}" class="form-control" required></div>
                    <div class="col-md-6 form-group"><label class="font-weight-bold">Nama</label><input type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control" required></div>
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold">Scope Data</label>
                        <select name="data_scope" class="form-control" required>
                            @foreach($dataScopeOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('data_scope', $role->data_scope ?: \App\Models\User::SCOPE_ALL) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12 form-group">
                        <label class="font-weight-bold">Permissions</label>
                        <div class="permission-transfer">
                            <div class="permission-transfer__panel">
                                <div class="permission-transfer__label">Permission Tersedia</div>
                                <select id="available-role-permissions" class="form-control permission-transfer__select" multiple size="12">
                                    @foreach($availablePermissions as $permission)
                                        <option value="{{ $permission->id }}">{{ $permission->name }} ({{ $permission->code }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-2">Pilih permission di kiri lalu pindahkan ke kanan.</small>
                            </div>
                            <div class="permission-transfer__actions">
                                <button type="button" class="btn btn-light-primary permission-transfer__button" data-transfer="add-role-permission" aria-label="Tambah permission">
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                                <button type="button" class="btn btn-light-primary permission-transfer__button" data-transfer="remove-role-permission" aria-label="Hapus permission">
                                    <i class="bi bi-chevron-left"></i>
                                </button>
                            </div>
                            <div class="permission-transfer__panel">
                                <div class="permission-transfer__label">Permission Dipilih</div>
                                <select id="selected-role-permissions" name="permission_ids[]" class="form-control permission-transfer__select" multiple size="12">
                                    @foreach($assignedPermissions as $permission)
                                        <option value="{{ $permission->id }}" selected>{{ $permission->name }} ({{ $permission->code }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-2">Permission di kanan akan dimiliki role ini.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap"><div class="text-muted font-size-sm py-2">Role adalah paket akses. Scope Data menentukan batas data yang terlihat user dengan role ini.</div><button class="btn btn-dark font-weight-bolder">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Role' }}</button></div>
        </form>
    </div>
@endsection

@section('scripts')
    @parent
    <script>
        (function () {
            const form = document.getElementById('role-form');
            const availablePermissions = document.getElementById('available-role-permissions');
            const selectedPermissions = document.getElementById('selected-role-permissions');

            if (!form || !availablePermissions || !selectedPermissions) {
                return;
            }

            const moveOptions = (source, target) => {
                Array.from(source.selectedOptions).forEach((option) => {
                    option.selected = false;
                    target.appendChild(option);
                });
            };

            document.querySelectorAll('[data-transfer="add-role-permission"]').forEach((button) => {
                button.addEventListener('click', function () {
                    moveOptions(availablePermissions, selectedPermissions);
                });
            });

            document.querySelectorAll('[data-transfer="remove-role-permission"]').forEach((button) => {
                button.addEventListener('click', function () {
                    moveOptions(selectedPermissions, availablePermissions);
                });
            });

            availablePermissions.addEventListener('dblclick', function () {
                moveOptions(availablePermissions, selectedPermissions);
            });

            selectedPermissions.addEventListener('dblclick', function () {
                moveOptions(selectedPermissions, availablePermissions);
            });

            form.addEventListener('submit', function () {
                Array.from(selectedPermissions.options).forEach((option) => {
                    option.selected = true;
                });
            });
        })();
    </script>
@endsection
