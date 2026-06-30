@extends('layouts.app')

@section('title', $isEdit ? 'Edit Menu' : 'Tambah Menu')

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap"><div class="card-title"><h3 class="card-label font-weight-bolder text-dark">{{ $isEdit ? 'EDIT MENU' : 'TAMBAH MENU' }}</h3></div><div class="card-toolbar"><a href="{{ route('menus.index') }}" class="btn btn-light btn-sm font-weight-bolder">Kembali</a></div></div>
        <form method="POST" action="{{ $isEdit ? route('menus.update', $menu->id) : route('menus.store') }}" id="menu-form">@csrf
            <div class="card-body">
                @php
                    $selectedPermissions = collect(old('permission_ids', $menu->permissions->pluck('id')->all() ?? []))
                        ->map(fn ($id) => (int) $id)
                        ->all();
                    $availablePermissions = $permissions->reject(fn ($permission) => in_array($permission->id, $selectedPermissions))->values();
                    $assignedPermissions = $permissions->filter(fn ($permission) => in_array($permission->id, $selectedPermissions))->values();
                @endphp
                <div class="row">
                    <div class="col-md-6 form-group"><label class="font-weight-bold">Kode</label><input type="text" name="code" value="{{ old('code', $menu->code) }}" class="form-control" required></div>
                    <div class="col-md-6 form-group"><label class="font-weight-bold">Nama</label><input type="text" name="name" value="{{ old('name', $menu->name) }}" class="form-control" required></div>
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold">Parent</label>
                        <select name="parent_id" class="form-control">
                            <option value="">-</option>
                            @foreach($menuParents as $parent)
                                @if(! $isEdit || $parent->id !== $menu->id)
                                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $menu->parent_id) === (string) $parent->id)>{{ $parent->name }} ({{ $parent->code }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group"><label class="font-weight-bold">Route Name</label><input type="text" name="route_name" value="{{ old('route_name', $menu->route_name) }}" class="form-control"></div>
                    <div class="col-md-6 form-group"><label class="font-weight-bold">Icon</label><input type="text" name="icon" value="{{ old('icon', $menu->icon) }}" class="form-control" placeholder="bi bi-grid"></div>
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold">Parameter URL <small class="text-muted font-weight-normal">(opsional)</small></label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text text-muted">?</span></div>
                            <input type="text" name="route_params" value="{{ old('route_params', $menu->route_params ? http_build_query($menu->route_params) : '') }}" class="form-control" placeholder="status=open&foo=bar">
                        </div>
                        <small class="text-muted">Kosongkan jika tidak ada parameter tambahan.</small>
                    </div>
                    <div class="col-md-6 form-group"><label class="font-weight-bold">Sort Order</label><input type="number" name="sort_order" min="0" value="{{ old('sort_order', $menu->sort_order ?? 0) }}" class="form-control"></div>
                    <div class="col-md-12 form-group">
                        <label class="font-weight-bold">Permissions yang Dibutuhkan</label>
                        <div class="permission-transfer">
                            <div class="permission-transfer__panel">
                                <div class="permission-transfer__label">Permission Tersedia</div>
                                <select id="available-menu-permissions" class="form-control permission-transfer__select" multiple size="12">
                                    @foreach($availablePermissions as $permission)
                                        <option value="{{ $permission->id }}">{{ $permission->name }} ({{ $permission->code }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-2">Pilih permission di kiri lalu pindahkan ke kanan.</small>
                            </div>
                            <div class="permission-transfer__actions">
                                <button type="button" class="btn btn-light-primary permission-transfer__button" data-transfer="add-menu-permission" aria-label="Tambah permission">
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                                <button type="button" class="btn btn-light-primary permission-transfer__button" data-transfer="remove-menu-permission" aria-label="Hapus permission">
                                    <i class="bi bi-chevron-left"></i>
                                </button>
                            </div>
                            <div class="permission-transfer__panel">
                                <div class="permission-transfer__label">Permission Dipilih</div>
                                <select id="selected-menu-permissions" name="permission_ids[]" class="form-control permission-transfer__select" multiple size="12">
                                    @foreach($assignedPermissions as $permission)
                                        <option value="{{ $permission->id }}" selected>{{ $permission->name }} ({{ $permission->code }})</option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-2">Menu hanya tampil jika user punya permission di kanan.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 form-group">
                        <label class="checkbox checkbox-outline checkbox-dark">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $menu->is_active ?? true))>
                            <span></span>Aktif
                        </label>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap"><div class="text-muted font-size-sm py-2">Menu tampil jika role user punya permission yang dipilih.</div><button class="btn btn-dark font-weight-bolder">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Menu' }}</button></div>
        </form>
    </div>
@endsection

@section('scripts')
    @parent
    <script>
        (function () {
            const form = document.getElementById('menu-form');
            const availablePermissions = document.getElementById('available-menu-permissions');
            const selectedPermissions = document.getElementById('selected-menu-permissions');

            if (!form || !availablePermissions || !selectedPermissions) {
                return;
            }

            const moveOptions = (source, target) => {
                Array.from(source.selectedOptions).forEach((option) => {
                    option.selected = false;
                    target.appendChild(option);
                });
            };

            document.querySelectorAll('[data-transfer="add-menu-permission"]').forEach((button) => {
                button.addEventListener('click', function () {
                    moveOptions(availablePermissions, selectedPermissions);
                });
            });

            document.querySelectorAll('[data-transfer="remove-menu-permission"]').forEach((button) => {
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
