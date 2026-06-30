<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends AdminController
{
    public function index(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_USER_MANAGE);

        $query = User::with('client')->orderBy('name');

        if ($ticketUser->dataScope() === User::SCOPE_CLIENT) {
            $query->where('client_id', $ticketUser->clientid);
        } elseif ($request->filled('client')) {
            $query->where('client_id', $request->integer('client'));
        }

        $canFilterClient = $ticketUser->dataScope() === User::SCOPE_ALL;

        return view('users.index', $this->masterViewData($ticketUser) + [
            'users'          => $query->get(),
            'clientOptions'  => $canFilterClient ? Client::orderBy('name')->get() : collect(),
            'selectedClient' => $request->integer('client') ?: null,
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_USER_MANAGE);

        $clientOptions = $ticketUser->dataScope() === User::SCOPE_CLIENT
            ? Client::where('id', $ticketUser->clientid)->get()
            : Client::orderBy('name')->get();

        return view('users.form', $this->masterViewData($ticketUser) + [
            'userModel' => new User(),
            'clientOptions' => $clientOptions,
            'roleOptions' => $this->roleOptions(),
            'isEdit' => false,
        ]);
    }

    public function edit(Request $request, string $userId): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_USER_MANAGE);

        $user = User::findOrFail($userId);

        if ($ticketUser->dataScope() === User::SCOPE_CLIENT && $user->clientid != $ticketUser->clientid) {
            abort(403);
        }

        $clientOptions = $ticketUser->dataScope() === User::SCOPE_CLIENT
            ? Client::where('id', $ticketUser->clientid)->get()
            : Client::orderBy('name')->get();

        return view('users.form', $this->masterViewData($ticketUser) + [
            'userModel' => $user,
            'clientOptions' => $clientOptions,
            'roleOptions' => $this->roleOptions(),
            'isEdit' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_USER_MANAGE);

        $isScopedClient = $ticketUser->dataScope() === User::SCOPE_CLIENT;

        $payload = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'userid' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'nohp' => ['nullable', 'string', 'max:20'],
            'level_user' => ['required', Rule::in(array_keys($this->roleOptions()))],
            'clientid' => ['nullable', 'integer', 'exists:clients,id'],
            'password' => ['required', 'string', 'min:4'],
            'position' => ['nullable', 'string', 'max:255'],
        ]);

        $user = new User();
        $internalRoles = [User::ROLE_ADMIN, User::ROLE_MANAGER, User::ROLE_ENGINEER];

        $resolvedClientId = $isScopedClient
            ? $ticketUser->clientid
            : ($payload['clientid'] ?: null);

        $user->userid = $payload['userid'];
        $user->nama = $payload['nama'];
        $user->email = $payload['email'];
        $user->nohp = $payload['nohp'] ?? '';
        $user->position = $payload['position'] ?? null;
        $user->password = Hash::make($payload['password']);
        $user->clientid = in_array($payload['level_user'], $internalRoles) ? null : $resolvedClientId;
        $user->remember_token = null;
        $user->avatar = '';
        $this->applyAudit($user, $ticketUser, true);
        $user->save();
        $user->syncAuthorization($payload['level_user']);

        return redirect()->route('users.index')->with('ticket_success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, string $userId): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_USER_MANAGE);
        $user = User::findOrFail($userId);

        $isScopedClient = $ticketUser->dataScope() === User::SCOPE_CLIENT;

        if ($isScopedClient && $user->clientid != $ticketUser->clientid) {
            abort(403);
        }

        $payload = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'userid' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id, 'id')],
            'nohp' => ['nullable', 'string', 'max:20'],
            'level_user' => ['required', Rule::in(array_keys($this->roleOptions()))],
            'clientid' => ['nullable', 'integer', 'exists:clients,id'],
            'password' => ['nullable', 'string', 'min:4'],
            'position' => ['nullable', 'string', 'max:255'],
        ]);

        $internalRoles = [User::ROLE_ADMIN, User::ROLE_MANAGER, User::ROLE_ENGINEER];

        $resolvedClientId = $isScopedClient
            ? $ticketUser->clientid
            : ($payload['clientid'] ?: null);

        $user->userid = $payload['userid'];
        $user->nama = $payload['nama'];
        $user->email = $payload['email'];
        $user->nohp = $payload['nohp'] ?? '';
        $user->position = $payload['position'] ?? null;
        $user->clientid = in_array($payload['level_user'], $internalRoles) ? null : $resolvedClientId;
        $this->applyAudit($user, $ticketUser);

        if (! empty($payload['password'])) {
            $user->password = Hash::make($payload['password']);
        }

        $user->save();
        $user->syncAuthorization($payload['level_user']);

        return redirect()->route('users.index')->with('ticket_success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, string $userId): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_USER_MANAGE);

        if ($ticketUser->id === $userId) {
            return redirect()->route('users.index')->with('ticket_error', 'Admin aktif tidak dapat menghapus akunnya sendiri.');
        }

        $user = User::findOrFail($userId);

        if ($ticketUser->dataScope() === User::SCOPE_CLIENT && $user->clientid != $ticketUser->clientid) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('users.index')->with('ticket_success', 'User berhasil dihapus.');
    }
}
