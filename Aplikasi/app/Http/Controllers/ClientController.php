<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Flow;
use App\Models\History;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClientController extends AdminController
{
    public function index(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_CLIENT_MANAGE);

        $clients = Client::withCount(['projects', 'users', 'tickets'])
            ->orderBy('name')
            ->get();

        // Health score per client: avg rating + activity this/last month
        $healthRows = DB::table('tickets')
            ->join('projects', 'projects.id', '=', 'tickets.project_id')
            ->select(
                'projects.client_id',
                DB::raw('ROUND(AVG(CASE WHEN tickets.rate > 0 THEN tickets.rate END), 2) as avg_rating'),
                DB::raw('SUM(CASE WHEN MONTH(tickets.created_at)=MONTH(CURDATE()) AND YEAR(tickets.created_at)=YEAR(CURDATE()) THEN 1 ELSE 0 END) as tickets_this_month'),
                DB::raw('SUM(CASE WHEN MONTH(tickets.created_at)=MONTH(DATE_SUB(CURDATE(),INTERVAL 1 MONTH)) AND YEAR(tickets.created_at)=YEAR(DATE_SUB(CURDATE(),INTERVAL 1 MONTH)) THEN 1 ELSE 0 END) as tickets_last_month')
            )
            ->groupBy('projects.client_id')
            ->get()
            ->keyBy('client_id');

        $healthScores = $clients->mapWithKeys(function ($client) use ($healthRows) {
            $row = $healthRows->get($client->id);
            return [$client->id => $this->calcHealthScore(
                $row?->avg_rating,
                (int) ($row?->tickets_this_month ?? 0),
                (int) ($row?->tickets_last_month ?? 0),
            )];
        });

        return view('clients.index', $this->masterViewData($ticketUser) + [
            'clients'      => $clients,
            'healthScores' => $healthScores,
        ]);
    }

    public function show(Request $request, int $clientId): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_CLIENT_MANAGE);
        $client = Client::withCount(['projects', 'users', 'tickets'])->findOrFail($clientId);

        $contactUsers = User::with('roles')
            ->where('client_id', $client->id)
            ->orderBy('name')
            ->get();

        $primaryContacts = $contactUsers
            ->filter(fn (User $user) => $user->hasAnyRole([User::ROLE_CLIENT, User::ROLE_SUPER_CLIENT]))
            ->values();

        $relatedProjects = Project::withCount('tickets')
            ->where('client_id', $client->id)
            ->orderBy('name')
            ->get();

        $recentTickets = Ticket::with(['project', 'creator', 'handler'])
            ->whereHas('project', fn ($query) => $query->where('client_id', $client->id))
            ->latest('created_at')
            ->limit(8)
            ->get();

        $openTicketsCount = Ticket::whereHas('project', fn ($query) => $query->where('client_id', $client->id))
            ->whereNull('approved_by_user_id')
            ->count();

        $flowStates = Flow::pluck('action_key', 'id');
        $flowBreakdown = Ticket::query()
            ->selectRaw('flow_id, COUNT(*) as total')
            ->whereHas('project', fn ($query) => $query->where('client_id', $client->id))
            ->groupBy('flow_id')
            ->pluck('total', 'flow_id');

        $stateCounts = [];
        foreach ($flowBreakdown as $flowId => $total) {
            $actionKey = $flowId ? ($flowStates[$flowId] ?? null) : null;
            $state = Flow::stateFrom($actionKey);
            $stateCounts[$state] = ($stateCounts[$state] ?? 0) + (int) $total;
        }

        $statusCards = collect($this->ticketStatuses())
            ->map(fn ($label, $state) => [
                'id' => $state,
                'label' => $label,
                'total' => $stateCounts[$state] ?? 0,
            ])
            ->values();

        $crmStats = \Illuminate\Support\Facades\DB::selectOne("
            SELECT
                ROUND(AVG(CASE WHEN t.approved_by_user_id IS NOT NULL THEN DATEDIFF(t.closed_at, t.created_at) END), 1) AS avg_resolution_days,
                ROUND(AVG(CASE WHEN t.rate > 0 THEN t.rate END), 2) AS avg_rating,
                SUM(CASE WHEN MONTH(t.created_at) = MONTH(CURDATE()) AND YEAR(t.created_at) = YEAR(CURDATE()) THEN 1 ELSE 0 END) AS tickets_this_month,
                SUM(CASE WHEN MONTH(t.created_at) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND YEAR(t.created_at) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) THEN 1 ELSE 0 END) AS tickets_last_month,
                COUNT(CASE WHEN t.rate > 0 THEN 1 END) AS total_rated,
                SUM(CASE WHEN t.approved_by_user_id IS NOT NULL THEN 1 ELSE 0 END) AS total_closed
            FROM tickets t
            INNER JOIN projects p ON p.id = t.project_id
            WHERE p.client_id = ?
        ", [$client->id]);

        $activity = History::query()
            ->join('tickets', 'tickets.id', '=', 'histories.ticket_id')
            ->join('projects', 'projects.id', '=', 'tickets.project_id')
            ->leftJoin('flows', 'flows.id', '=', 'histories.flow_id')
            ->leftJoin('users', 'users.id', '=', 'histories.user_id')
            ->where('projects.client_id', $client->id)
            ->select(
                'histories.id',
                'histories.description',
                'histories.created_at',
                'tickets.code as ticketid',
                'flows.action_key',
                'users.name as actor_name'
            )
            ->latest('histories.created_at')
            ->limit(20)
            ->get();

        $healthScore = $this->calcHealthScore(
            $crmStats->avg_rating ?? null,
            (int) ($crmStats->tickets_this_month ?? 0),
            (int) ($crmStats->tickets_last_month ?? 0),
        );

        return view('clients.show', $this->masterViewData($ticketUser) + [
            'client'          => $client,
            'contactUsers'    => $primaryContacts->isNotEmpty() ? $primaryContacts : $contactUsers,
            'relatedProjects' => $relatedProjects,
            'recentTickets'   => $recentTickets,
            'openTicketsCount'=> $openTicketsCount,
            'statusCards'     => $statusCards,
            'activity'        => $activity,
            'crmStats'        => $crmStats,
            'healthScore'     => $healthScore,
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_CLIENT_MANAGE);

        return view('clients.form', $this->masterViewData($ticketUser) + [
            'client' => new Client(),
            'isEdit' => false,
        ]);
    }

    public function edit(Request $request, int $clientId): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_CLIENT_MANAGE);

        return view('clients.form', $this->masterViewData($ticketUser) + [
            'client' => Client::findOrFail($clientId),
            'isEdit' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_CLIENT_MANAGE);

        $payload = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'area' => ['required', 'string', 'max:20'],
            'phn' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100', 'unique:clients,email'],
            'mou_date' => ['required', 'date'],
            'website' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'string', 'max:500'],
        ]);

        $client = new Client($payload + ['grup' => 1]);
        $this->applyAudit($client, $ticketUser, true);
        $client->save();

        return redirect()->route('clients.index')->with('ticket_success', 'Client berhasil ditambahkan.');
    }

    public function update(Request $request, int $clientId): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_CLIENT_MANAGE);
        $client = Client::findOrFail($clientId);

        $payload = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'area' => ['required', 'string', 'max:20'],
            'phn' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100', Rule::unique('clients', 'email')->ignore($client->id)],
            'mou_date' => ['required', 'date'],
            'website' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'string', 'max:500'],
        ]);

        $client->fill($payload);
        $this->applyAudit($client, $ticketUser);
        $client->save();

        return redirect()->route('clients.index')->with('ticket_success', 'Client berhasil diperbarui.');
    }

    public function destroy(Request $request, int $clientId): RedirectResponse
    {
        $this->authorizedUser($request, User::PERMISSION_CLIENT_MANAGE);
        Client::findOrFail($clientId)->delete();

        return redirect()->route('clients.index')->with('ticket_success', 'Client berhasil dihapus.');
    }
}
