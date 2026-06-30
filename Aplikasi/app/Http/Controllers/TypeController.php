<?php

namespace App\Http\Controllers;

use App\Models\Type;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TypeController extends AdminController
{
    public function index(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_TYPE_MANAGE);

        return view('types.index', $this->masterViewData($ticketUser) + [
            'types' => Type::orderBy('description')->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_TYPE_MANAGE);

        return view('types.form', $this->masterViewData($ticketUser) + [
            'type' => new Type(),
            'isEdit' => false,
        ]);
    }

    public function edit(Request $request, string $typeId): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_TYPE_MANAGE);
        $type = Type::resolveRouteBindingValue($typeId) ?? abort(404);

        return view('types.form', $this->masterViewData($ticketUser) + [
            'type' => $type,
            'isEdit' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_TYPE_MANAGE);

        $payload = $request->validate([
            'keterangan' => ['required', 'string', 'max:50'],
            'sla_days'   => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $type = new Type([
            'jns_ticket' => $this->generatePrefixedId(Type::query(), 'code', 'J', 4),
            'name'       => $payload['keterangan'],
            'keterangan' => $payload['keterangan'],
            'sla_days'   => $payload['sla_days'] ?? null,
        ]);
        $this->applyAudit($type, $ticketUser, true);
        $type->save();

        return redirect()->route('types.index')->with('ticket_success', 'Issue type berhasil ditambahkan.');
    }

    public function update(Request $request, string $typeId): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_TYPE_MANAGE);
        $type = Type::resolveRouteBindingValue($typeId) ?? abort(404);

        $payload = $request->validate([
            'keterangan' => ['required', 'string', 'max:50'],
            'sla_days'   => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $type->name      = $payload['keterangan'];
        $type->keterangan = $payload['keterangan'];
        $type->sla_days  = $payload['sla_days'] ?? null;
        $this->applyAudit($type, $ticketUser);
        $type->save();

        return redirect()->route('types.index')->with('ticket_success', 'Issue type berhasil diperbarui.');
    }

    public function destroy(Request $request, string $typeId): RedirectResponse
    {
        $this->authorizedUser($request, User::PERMISSION_TYPE_MANAGE);
        (Type::resolveRouteBindingValue($typeId) ?? abort(404))->delete();

        return redirect()->route('types.index')->with('ticket_success', 'Issue type berhasil dihapus.');
    }
}
