<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Flow;
use App\Models\Mandays;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, User::PERMISSION_DASHBOARD_VIEW);

        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->endOfMonth()->toDateString());

        $homeClient = $this->homeClient($ticketUser);
        $homeIt = $this->homeIt($ticketUser);
        $homeManager = $this->homeManager();
        $pointUser = [];
        $userProgress = [];
        $feedbackSummary = null;
        $lowRatingClients = collect();

        if ($ticketUser->hasAnyRole([User::ROLE_MANAGER, User::ROLE_ADMIN])) {
            $pointUser = DB::select("
                SELECT nama, SUM(total_rate) AS total FROM (
                    SELECT c.name AS nama, SUM(a.rate) AS total_rate
                    FROM tickets a
                    INNER JOIN users c ON c.id = a.assigned_user_id
                    INNER JOIN user_role ur ON ur.user_id = c.id
                    INNER JOIN roles r ON r.id = ur.role_id AND r.code = 'I'
                    WHERE a.approved_by_user_id IS NOT NULL
                      AND DATE(a.internal_deadline) BETWEEN ? AND ?
                    GROUP BY c.name
                    UNION ALL
                    SELECT c.name AS nama, SUM(a.rate) AS total_rate
                    FROM tickets a
                    INNER JOIN users c ON c.id = a.secondary_assigned_user_id
                    INNER JOIN user_role ur ON ur.user_id = c.id
                    INNER JOIN roles r ON r.id = ur.role_id AND r.code = 'I'
                    WHERE a.approved_by_user_id IS NOT NULL
                      AND DATE(a.internal_deadline) BETWEEN ? AND ?
                    GROUP BY c.name
                ) ticket GROUP BY nama ORDER BY total DESC
            ", [$dari, $sampai, $dari, $sampai]);

            $userProgress = DB::select("
                SELECT b.name AS nama,
                    SUM(CASE WHEN a.approved_by_user_id IS NOT NULL AND b.id = a.assigned_user_id THEN 1 ELSE 0 END) AS tiket_selesai,
                    SUM(CASE WHEN a.approved_by_user_id IS NOT NULL AND b.id = a.secondary_assigned_user_id THEN 1 ELSE 0 END) AS tiket_checked,
                    SUM(CASE WHEN a.approved_by_user_id IS NOT NULL AND b.id = a.assigned_user_id AND DATEDIFF(a.internal_deadline, a.closed_at) = 0 THEN 1 ELSE 0 END) AS selesai_tepat_waktu,
                    SUM(CASE WHEN a.approved_by_user_id IS NOT NULL AND b.id = a.assigned_user_id AND DATEDIFF(a.internal_deadline, a.closed_at) > 0 THEN 1 ELSE 0 END) AS selesai_awal_waktu,
                    SUM(CASE WHEN a.approved_by_user_id IS NOT NULL AND b.id = a.assigned_user_id AND DATEDIFF(a.internal_deadline, a.closed_at) < 0 THEN 1 ELSE 0 END) AS selesai_lewat_waktu,
                    SUM(CASE WHEN a.approved_by_user_id IS NULL AND b.id = a.assigned_user_id AND DATEDIFF(a.internal_deadline, CURDATE()) > 0 THEN 1 ELSE 0 END) AS tiket_ongoing,
                    SUM(CASE WHEN a.approved_by_user_id IS NULL AND b.id = a.assigned_user_id AND DATEDIFF(a.internal_deadline, CURDATE()) < 0 THEN 1 ELSE 0 END) AS tiket_ongoing_lewat_waktu
                FROM tickets a
                INNER JOIN users b ON (b.id = a.assigned_user_id OR b.id = a.secondary_assigned_user_id)
                INNER JOIN user_role ur ON ur.user_id = b.id
                INNER JOIN roles r ON r.id = ur.role_id AND r.code = 'I'
                WHERE DATE(a.internal_deadline) BETWEEN ? AND ?
                GROUP BY b.name
            ", [$dari, $sampai]);

            $feedbackSummary = DB::selectOne("
                SELECT
                    ROUND(AVG(rate), 2) AS avg_bulan_ini,
                    COUNT(*) AS total_rated
                FROM tickets
                WHERE rate > 0
                  AND DATE(updated_at) BETWEEN ? AND ?
            ", [$dari, $sampai]);

            $lowRatingClients = DB::select("
                SELECT c.name AS client_name, ROUND(AVG(t.rate), 2) AS avg_rating
                FROM tickets t
                JOIN projects p ON p.id = t.project_id
                JOIN clients c ON c.id = p.client_id
                WHERE t.rate > 0
                  AND DATE(t.updated_at) BETWEEN ? AND ?
                GROUP BY c.id, c.name
                HAVING avg_rating < 3
                ORDER BY avg_rating ASC
                LIMIT 5
            ", [$dari, $sampai]);
        }

        return view('dashboard.index', [
            'ticketUser'       => $ticketUser,
            'homeClient'       => $homeClient,
            'homeIt'           => $homeIt,
            'homeManager'      => $homeManager,
            'pointUser'        => $pointUser,
            'userProgress'     => $userProgress,
            'feedbackSummary'  => $feedbackSummary,
            'lowRatingClients' => $lowRatingClients,
            'dari'             => $dari,
            'sampai'           => $sampai,
            'isManagerOrAdmin' => $ticketUser->hasAnyRole([User::ROLE_MANAGER, User::ROLE_ADMIN]),
            'isClientSide'     => $ticketUser->hasAnyRole([User::ROLE_CLIENT, User::ROLE_SUPER_CLIENT, User::ROLE_ADMIN]),
            'isEngineer'       => $ticketUser->hasRole(User::ROLE_ENGINEER),
        ]);
    }

    public function retention(Request $request): View
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizeAnyRole($ticketUser, [User::ROLE_ADMIN, User::ROLE_MANAGER]);

        $clients = Client::withCount(['projects', 'tickets'])->orderBy('name')->get();

        $healthRows = DB::table('tickets')
            ->join('projects', 'projects.id', '=', 'tickets.project_id')
            ->select(
                'projects.client_id',
                DB::raw('ROUND(AVG(CASE WHEN tickets.rate > 0 THEN tickets.rate END), 2) as avg_rating'),
                DB::raw('MAX(tickets.created_at) as last_ticket_at'),
                DB::raw('SUM(CASE WHEN MONTH(tickets.created_at)=MONTH(CURDATE()) AND YEAR(tickets.created_at)=YEAR(CURDATE()) THEN 1 ELSE 0 END) as tickets_this_month'),
                DB::raw('SUM(CASE WHEN MONTH(tickets.created_at)=MONTH(DATE_SUB(CURDATE(),INTERVAL 1 MONTH)) AND YEAR(tickets.created_at)=YEAR(DATE_SUB(CURDATE(),INTERVAL 1 MONTH)) THEN 1 ELSE 0 END) as tickets_last_month')
            )
            ->groupBy('projects.client_id')
            ->get()
            ->keyBy('client_id');

        $scoredClients = $clients->map(function ($client) use ($healthRows) {
            $row = $healthRows->get($client->id);
            $score = $this->calcHealthScore(
                $row?->avg_rating,
                (int) ($row?->tickets_this_month ?? 0),
                (int) ($row?->tickets_last_month ?? 0),
            );
            return (object) [
                'id'             => $client->id,
                'name'           => $client->name,
                'health_score'   => $score,
                'avg_rating'     => $row?->avg_rating,
                'last_ticket_at' => $row?->last_ticket_at,
                'tickets_count'  => $client->tickets_count,
            ];
        });

        $atRisk    = $scoredClients->filter(fn ($c) => $c->health_score < 40)->sortBy('health_score')->values();
        $watchList = $scoredClients->filter(fn ($c) => $c->health_score >= 40 && $c->health_score < 70)->sortBy('health_score')->values();

        $expiringContracts = Mandays::with(['client', 'project'])
            ->whereBetween('maintenance_expiry_date', [now()->toDateString(), now()->addDays(30)->toDateString()])
            ->orderBy('maintenance_expiry_date')
            ->get();

        $avgRatingThisMonth = DB::table('tickets')
            ->whereRaw('MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())')
            ->where('rate', '>', 0)
            ->avg('rate');

        return view('dashboard.retention', [
            'ticketUser'         => $ticketUser,
            'atRisk'             => $atRisk,
            'watchList'          => $watchList,
            'expiringContracts'  => $expiringContracts,
            'avgRatingThisMonth' => $avgRatingThisMonth ? round($avgRatingThisMonth, 1) : null,
            'totalClients'       => $clients->count(),
            'atRiskCount'        => $atRisk->count(),
        ]);
    }

    protected function homeClient($ticketUser): object
    {
        if ($ticketUser->dataScope() === User::SCOPE_SELF) {
            return DB::selectOne("
                SELECT
                    SUM(CASE WHEN approved_by_user_id IS NOT NULL THEN 1 ELSE 0 END) AS selesai,
                    SUM(CASE WHEN assigned_user_id IS NOT NULL AND approved_by_user_id IS NULL THEN 1 ELSE 0 END) AS ongoing
                FROM tickets
                WHERE created_by = ?
            ", [$ticketUser->id]);
        }

        if ($ticketUser->dataScope() === User::SCOPE_CLIENT) {
            return DB::selectOne("
                SELECT
                    SUM(CASE WHEN t.approved_by_user_id IS NOT NULL THEN 1 ELSE 0 END) AS selesai,
                    SUM(CASE WHEN t.assigned_user_id IS NOT NULL AND t.approved_by_user_id IS NULL THEN 1 ELSE 0 END) AS ongoing
                FROM tickets t
                INNER JOIN projects p ON p.id = t.project_id
                WHERE p.client_id = ?
            ", [$ticketUser->clientid]);
        }

        return DB::selectOne("
            SELECT
                SUM(CASE WHEN approved_by_user_id IS NOT NULL THEN 1 ELSE 0 END) AS selesai,
                SUM(CASE WHEN assigned_user_id IS NOT NULL AND approved_by_user_id IS NULL THEN 1 ELSE 0 END) AS ongoing
            FROM tickets
        ");
    }

    protected function homeManager(): object
    {
        return DB::selectOne("
            SELECT
                SUM(CASE WHEN approved_by_user_id IS NOT NULL AND DATEDIFF(internal_deadline, closed_at)=0 THEN 1 ELSE 0 END) AS selesai_tepat_waktu,
                SUM(CASE WHEN approved_by_user_id IS NOT NULL AND DATEDIFF(internal_deadline, closed_at)>0 THEN 1 ELSE 0 END) AS selesai_awal_waktu,
                SUM(CASE WHEN approved_by_user_id IS NOT NULL AND DATEDIFF(internal_deadline, closed_at)<0 THEN 1 ELSE 0 END) AS selesai_lewat_waktu,
                SUM(CASE WHEN approved_by_user_id IS NULL AND DATEDIFF(internal_deadline, CURDATE())>0 THEN 1 ELSE 0 END) AS tiket_ongoing,
                SUM(CASE WHEN approved_by_user_id IS NULL AND DATEDIFF(internal_deadline, CURDATE())<0 THEN 1 ELSE 0 END) AS tiket_ongoing_lewat_waktu
            FROM tickets
        ");
    }

    protected function homeIt($ticketUser): object
    {
        $onHandleIds = Flow::whereIn('action_key', ['assign_ticket', 'claim_ticket'])
            ->pluck('id')->implode(',') ?: 'NULL';
        $doneOrClosedIds = Flow::whereIn('action_key', ['mark_done', 'close_ticket', 'rate_ticket'])
            ->pluck('id')->implode(',') ?: 'NULL';

        return DB::selectOne("
            SELECT
                SUM(CASE WHEN a.assigned_user_id = ? THEN 1 ELSE 0 END) AS ticket_handle,
                SUM(CASE WHEN a.secondary_assigned_user_id = ? THEN 1 ELSE 0 END) AS ticket_checked,
                SUM(CASE WHEN a.assigned_user_id = ? AND a.flow_id IN ({$onHandleIds}) THEN 1 ELSE 0 END) AS ticket_undone,
                SUM(CASE WHEN a.assigned_user_id = ? AND a.flow_id IN ({$doneOrClosedIds}) THEN 1 ELSE 0 END) AS ticket_done,
                SUM(CASE WHEN a.assigned_user_id = ? AND a.approved_by_user_id IS NOT NULL THEN 1 ELSE 0 END) AS ticket_approved,
                0 AS ticket_got_rejected
            FROM tickets a
        ", [
            $ticketUser->id,
            $ticketUser->id,
            $ticketUser->id,
            $ticketUser->id,
            $ticketUser->id,
        ]);
    }
}
