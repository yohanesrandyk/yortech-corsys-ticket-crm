<?php

namespace App\Services;

use App\Models\Flow;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class MenuBuilder
{
    public function buildForUser(User $user, Request $request): array
    {
        $currentRoute = $request->route()?->getName();
        $statusCounts = $this->resolveStatusCounts($user);

        $menus = Menu::query()
            ->with([
                'permissions:id,code',
                'children.permissions:id,code',
            ])
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $items = $menus
            ->map(fn (Menu $menu) => $this->transformMenu($menu, $user, $request, $currentRoute, $statusCounts))
            ->filter()
            ->values();

        $quickLinks = collect($items)
            ->firstWhere('code', 'ticketing')['children'] ?? [];

        return [
            'items' => $items,
            'quick_links' => collect($quickLinks)
                ->filter(fn (array $item) => isset($item['route_params']['status']))
                ->take(4)
                ->values(),
        ];
    }

    protected function transformMenu(Menu $menu, User $user, Request $request, ?string $currentRoute, array $statusCounts): ?array
    {
        if (! $this->canSeeMenu($menu, $user)) {
            return null;
        }

        $children = $menu->children
            ->where('is_active', true)
            ->sortBy('sort_order')
            ->map(fn (Menu $child) => $this->transformMenu($child, $user, $request, $currentRoute, $statusCounts))
            ->filter()
            ->values();

        if ($menu->route_name === null && $children->isEmpty()) {
            return null;
        }

        $params = $this->resolveRouteParams($menu, $user);
        $isActive = $this->isActive($menu, $request, $currentRoute, $children);

        return [
            'code' => $menu->code,
            'name' => $menu->name,
            'icon' => $menu->icon,
            'route_name' => $menu->route_name,
            'route_params' => $params,
            'url' => $menu->route_name && Route::has($menu->route_name) ? route($menu->route_name, $params) : null,
            'is_active' => $isActive,
            'badge' => $this->resolveBadge($menu, $user, $statusCounts),
            'children' => $children,
        ];
    }

    protected function canSeeMenu(Menu $menu, User $user): bool
    {
        if (! $menu->is_active) {
            return false;
        }

        if ($menu->permissions->isNotEmpty()) {
            foreach ($menu->permissions as $permission) {
                if (! $user->hasPermission($permission->code)) {
                    return false;
                }
            }
        }

        return true;
    }

    protected function resolveRouteParams(Menu $menu, User $user): array
    {
        $params = (array) ($menu->route_params ?? []);

        if (in_array($menu->route_name, ['tickets.report', 'tickets.feedback'], true) && $user->isClientSide() && $user->clientid) {
            $params['client'] = $user->clientid;
        }

        return $params;
    }

    protected function resolveBadge(Menu $menu, User $user, array $statusCounts): ?array
    {
        $status = $menu->route_params['status'] ?? null;
        if ($status !== null) {
            $count = $statusCounts[(string) $status] ?? 0;
            if ($count < 1) {
                return null;
            }

            return [
                'value' => $count,
                'class' => Flow::menuBadgeForState((string) $status),
            ];
        }

        if ($menu->code === 'telegram.guide' && ! $user->telegram_chat_id) {
            return ['value' => '!', 'class' => 'warning'];
        }

        return null;
    }

    protected function isActive(Menu $menu, Request $request, ?string $currentRoute, Collection $children): bool
    {
        if ($children->contains(fn (array $child) => $child['is_active'])) {
            return true;
        }

        if (! $menu->route_name || $menu->route_name !== $currentRoute) {
            if ($menu->code === 'tickets.index' && str_starts_with((string) $currentRoute, 'tickets.')
                && ! in_array($currentRoute, ['tickets.create', 'tickets.report', 'tickets.feedback'], true)) {
                return true;
            }

            return false;
        }

        $expectedParams = (array) ($menu->route_params ?? []);
        foreach ($expectedParams as $key => $value) {
            if ((string) $request->query($key) !== (string) $value) {
                return false;
            }
        }

        return true;
    }

    protected function resolveStatusCounts(User $user): array
    {
        // Load all flow action_keys so we can map flow_id → state
        $flowStates = DB::table('flows')->pluck('action_key', 'id');

        $query = DB::table('tickets')
            ->leftJoin('projects', 'projects.id', '=', 'tickets.project_id')
            ->selectRaw('tickets.flow_id, COUNT(*) as cnt')
            ->groupBy('tickets.flow_id');

        app(DataScopeService::class)->applyTicketScope($query, $user, [
            'creator' => 'tickets.created_by',
            'client' => 'projects.client_id',
            'assigned' => ['tickets.assigned_user_id'],
        ]);

        $counts = [];
        foreach ($query->get() as $row) {
            $actionKey = $row->flow_id ? ($flowStates[$row->flow_id] ?? null) : null;
            $state = Flow::stateFrom($actionKey);
            $counts[$state] = ($counts[$state] ?? 0) + (int) $row->cnt;
        }

        // Engineers also see all open tickets (not just their own)
        if ($user->hasRole(User::ROLE_ENGINEER)) {
            $counts['open'] = (int) DB::table('tickets')->whereNull('flow_id')->count();
        }

        return $counts;
    }
}
