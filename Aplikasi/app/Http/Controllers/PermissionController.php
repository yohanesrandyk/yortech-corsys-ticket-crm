<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionController extends AdminController
{
    public function index(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_PERMISSION_MANAGE);

        return view('permissions.index', $this->masterViewData($ticketUser) + [
            'permissions' => Permission::with('roles')->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_PERMISSION_MANAGE);

        return view('permissions.form', $this->masterViewData($ticketUser) + [
            'permission' => new Permission(),
            'isEdit' => false,
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function edit(Request $request, string $permissionId): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_PERMISSION_MANAGE);
        $permission = Permission::with('roles')->findOrFail((int) $permissionId);

        return view('permissions.form', $this->masterViewData($ticketUser) + [
            'permission' => $permission,
            'isEdit' => true,
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_PERMISSION_MANAGE);
        $payload = $this->validatePermission($request);

        $permission = new Permission([
            'code' => $payload['code'],
            'name' => $payload['name'],
        ]);
        $this->applyAudit($permission, $ticketUser, true);
        $permission->save();
        $permission->roles()->sync($payload['role_ids'] ?? []);

        return redirect()->route('permissions.index')->with('ticket_success', 'Permission berhasil ditambahkan.');
    }

    public function update(Request $request, string $permissionId): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_PERMISSION_MANAGE);
        $permission = Permission::findOrFail((int) $permissionId);
        $payload = $this->validatePermission($request, $permission->id);

        $permission->code = $payload['code'];
        $permission->name = $payload['name'];
        $this->applyAudit($permission, $ticketUser);
        $permission->save();
        $permission->roles()->sync($payload['role_ids'] ?? []);

        return redirect()->route('permissions.index')->with('ticket_success', 'Permission berhasil diperbarui.');
    }

    public function destroy(Request $request, string $permissionId): RedirectResponse
    {
        $this->authorizedUser($request, User::PERMISSION_PERMISSION_MANAGE);
        Permission::findOrFail((int) $permissionId)->delete();

        return redirect()->route('permissions.index')->with('ticket_success', 'Permission berhasil dihapus.');
    }

    protected function validatePermission(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:100', $ignoreId ? 'unique:permissions,code,'.$ignoreId : 'unique:permissions,code'],
            'name' => ['required', 'string', 'max:255'],
            'role_ids' => ['nullable', 'array'],
            'role_ids.*' => ['integer', 'exists:roles,id'],
        ]);
    }
}
