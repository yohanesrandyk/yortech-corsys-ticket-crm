<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends AdminController
{
    public function index(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_ROLE_MANAGE);

        return view('roles.index', $this->masterViewData($ticketUser) + [
            'roles' => Role::with('permissions')->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_ROLE_MANAGE);

        return view('roles.form', $this->masterViewData($ticketUser) + [
            'role' => new Role(),
            'isEdit' => false,
            'permissions' => Permission::orderBy('name')->get(),
            'dataScopeOptions' => $this->dataScopeOptions(),
        ]);
    }

    public function edit(Request $request, string $roleId): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_ROLE_MANAGE);
        $role = Role::with('permissions')->findOrFail((int) $roleId);

        return view('roles.form', $this->masterViewData($ticketUser) + [
            'role' => $role,
            'isEdit' => true,
            'permissions' => Permission::orderBy('name')->get(),
            'dataScopeOptions' => $this->dataScopeOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_ROLE_MANAGE);
        $payload = $this->validateRole($request);

        $role = new Role([
            'code' => $payload['code'],
            'name' => $payload['name'],
            'data_scope' => $payload['data_scope'],
        ]);
        $this->applyAudit($role, $ticketUser, true);
        $role->save();
        $role->permissions()->sync($payload['permission_ids'] ?? []);

        return redirect()->route('roles.index')->with('ticket_success', 'Role berhasil ditambahkan.');
    }

    public function update(Request $request, string $roleId): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_ROLE_MANAGE);
        $role = Role::findOrFail((int) $roleId);
        $payload = $this->validateRole($request, $role->id);

        $role->code = $payload['code'];
        $role->name = $payload['name'];
        $role->data_scope = $payload['data_scope'];
        $this->applyAudit($role, $ticketUser);
        $role->save();
        $role->permissions()->sync($payload['permission_ids'] ?? []);

        return redirect()->route('roles.index')->with('ticket_success', 'Role berhasil diperbarui.');
    }

    public function destroy(Request $request, string $roleId): RedirectResponse
    {
        $this->authorizedUser($request, User::PERMISSION_ROLE_MANAGE);
        Role::findOrFail((int) $roleId)->delete();

        return redirect()->route('roles.index')->with('ticket_success', 'Role berhasil dihapus.');
    }

    protected function validateRole(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', $ignoreId ? 'unique:roles,code,'.$ignoreId : 'unique:roles,code'],
            'name' => ['required', 'string', 'max:255'],
            'data_scope' => ['required', 'string', 'in:'.implode(',', array_keys($this->dataScopeOptions()))],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
        ]);
    }
}
