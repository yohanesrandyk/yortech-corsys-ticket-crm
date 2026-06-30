<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuleController extends AdminController
{
    public function index(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MODULE_MANAGE);

        return view('modules.index', $this->masterViewData($ticketUser) + [
            'modules' => Module::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MODULE_MANAGE);

        return view('modules.form', $this->masterViewData($ticketUser) + [
            'module' => new Module(),
            'isEdit' => false,
        ]);
    }

    public function edit(Request $request, string $moduleId): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MODULE_MANAGE);
        $module = Module::resolveRouteBindingValue($moduleId) ?? abort(404);

        return view('modules.form', $this->masterViewData($ticketUser) + [
            'module' => $module,
            'isEdit' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MODULE_MANAGE);

        $payload = $request->validate([
            'modul_name' => ['required', 'string', 'max:100'],
        ]);

        $module = new Module([
            'modulid' => $this->generatePrefixedId(Module::query(), 'code', 'M', 4),
            'modul_name' => $payload['modul_name'],
        ]);
        $this->applyAudit($module, $ticketUser, true);
        $module->save();

        return redirect()->route('modules.index')->with('ticket_success', 'Module berhasil ditambahkan.');
    }

    public function update(Request $request, string $moduleId): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MODULE_MANAGE);
        $module = Module::resolveRouteBindingValue($moduleId) ?? abort(404);

        $payload = $request->validate([
            'modul_name' => ['required', 'string', 'max:100'],
        ]);

        $module->fill($payload);
        $this->applyAudit($module, $ticketUser);
        $module->save();

        return redirect()->route('modules.index')->with('ticket_success', 'Module berhasil diperbarui.');
    }

    public function destroy(Request $request, string $moduleId): RedirectResponse
    {
        $this->authorizedUser($request, User::PERMISSION_MODULE_MANAGE);
        (Module::resolveRouteBindingValue($moduleId) ?? abort(404))->delete();

        return redirect()->route('modules.index')->with('ticket_success', 'Module berhasil dihapus.');
    }
}
