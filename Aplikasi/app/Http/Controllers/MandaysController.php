<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Mandays;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MandaysController extends AdminController
{
    public function index(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MANDAYS_MANAGE);

        $mandays = Mandays::with(['client', 'project'])
            ->orderByDesc('maintenance_expiry_date')
            ->get();

        return view('mandays.index', $this->masterViewData($ticketUser) + [
            'mandays' => $mandays,
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MANDAYS_MANAGE);

        return view('mandays.form', $this->masterViewData($ticketUser) + [
            'mandays'  => new Mandays(),
            'clients'  => Client::orderBy('name')->get(),
            'projects' => Project::orderBy('name')->get(),
            'isEdit'   => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MANDAYS_MANAGE);

        $payload = $request->validate([
            'client_id'               => ['required', 'integer', 'exists:clients,id'],
            'project_id'              => ['nullable', 'integer', 'exists:projects,id'],
            'free_days'               => ['required', 'integer', 'min:0'],
            'cost_per_day'            => ['required', 'integer', 'min:0'],
            'maintenance_start_date'  => ['required', 'date'],
            'maintenance_expiry_date' => ['required', 'date', 'after:maintenance_start_date'],
        ]);

        $mandays = new Mandays($payload);
        $this->applyAudit($mandays, $ticketUser, true);
        $mandays->save();

        return redirect()->route('mandays.index')
            ->with('ticket_success', 'Kontrak mandays berhasil ditambahkan.');
    }

    public function edit(Request $request, int $id): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MANDAYS_MANAGE);
        $mandays    = Mandays::findOrFail($id);

        return view('mandays.form', $this->masterViewData($ticketUser) + [
            'mandays'  => $mandays,
            'clients'  => Client::orderBy('name')->get(),
            'projects' => Project::where('client_id', $mandays->client_id)->orderBy('name')->get(),
            'isEdit'   => true,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MANDAYS_MANAGE);
        $mandays    = Mandays::findOrFail($id);

        $payload = $request->validate([
            'client_id'               => ['required', 'integer', 'exists:clients,id'],
            'project_id'              => ['nullable', 'integer', 'exists:projects,id'],
            'free_days'               => ['required', 'integer', 'min:0'],
            'cost_per_day'            => ['required', 'integer', 'min:0'],
            'maintenance_start_date'  => ['required', 'date'],
            'maintenance_expiry_date' => ['required', 'date', 'after:maintenance_start_date'],
        ]);

        $mandays->fill($payload);
        $this->applyAudit($mandays, $ticketUser);
        $mandays->save();

        return redirect()->route('mandays.index')
            ->with('ticket_success', 'Kontrak mandays berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $this->authorizedUser($request, User::PERMISSION_MANDAYS_MANAGE);
        Mandays::findOrFail($id)->delete();

        return redirect()->route('mandays.index')
            ->with('ticket_success', 'Kontrak mandays berhasil dihapus.');
    }
}
