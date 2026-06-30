<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends AdminController
{
    public function index(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, \App\Models\User::PERMISSION_PROJECT_MANAGE);

        return view('projects.index', $this->masterViewData($ticketUser) + [
            'projects' => Project::with(['client'])->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, \App\Models\User::PERMISSION_PROJECT_MANAGE);

        return view('projects.form', $this->masterViewData($ticketUser) + [
            'project'       => new Project(),
            'clientOptions' => Client::orderBy('name')->get(),
            'isEdit'        => false,
        ]);
    }

    public function edit(Request $request, string $projectId): View
    {
        $ticketUser = $this->authorizedUser($request, \App\Models\User::PERMISSION_PROJECT_MANAGE);
        $project = Project::resolveRouteBindingValue($projectId) ?? abort(404);

        return view('projects.form', $this->masterViewData($ticketUser) + [
            'project'       => $project,
            'clientOptions' => Client::orderBy('name')->get(),
            'isEdit'        => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, \App\Models\User::PERMISSION_PROJECT_MANAGE);

        $payload = $request->validate([
            'project_name' => ['required', 'string', 'max:100'],
            'clientid'     => ['required', 'integer', 'exists:clients,id'],
            'description'  => ['nullable', 'string'],
        ]);

        $project = new Project([
            'projectid'    => $this->generatePrefixedId(Project::query(), 'code', 'P', 4),
            'project_name' => $payload['project_name'],
            'clientid'     => $payload['clientid'],
            'description'  => $payload['description'] ?? null,
        ]);
        $this->applyAudit($project, $ticketUser, true);
        $project->save();

        return redirect()->route('projects.index')->with('ticket_success', 'Project berhasil ditambahkan.');
    }

    public function update(Request $request, string $projectId): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, \App\Models\User::PERMISSION_PROJECT_MANAGE);
        $project = Project::resolveRouteBindingValue($projectId) ?? abort(404);

        $payload = $request->validate([
            'project_name' => ['required', 'string', 'max:100'],
            'clientid'     => ['required', 'integer', 'exists:clients,id'],
            'description'  => ['nullable', 'string'],
        ]);

        $project->fill($payload);
        $this->applyAudit($project, $ticketUser);
        $project->save();

        return redirect()->route('projects.index')->with('ticket_success', 'Project berhasil diperbarui.');
    }

    public function destroy(Request $request, string $projectId): RedirectResponse
    {
        $this->authorizedUser($request, \App\Models\User::PERMISSION_PROJECT_MANAGE);
        (Project::resolveRouteBindingValue($projectId) ?? abort(404))->delete();

        return redirect()->route('projects.index')->with('ticket_success', 'Project berhasil dihapus.');
    }
}
