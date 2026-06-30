<?php

namespace App\Http\Controllers;

use App\Models\Flow;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpKernel\Exception\HttpException;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function ticketUser(Request $request): User
    {
        return User::findOrFail($request->session()->get('ticket_user_id'));
    }

    protected function generatePrefixedId(Builder $query, string $column, string $prefix, int $padLength): string
    {
        $latest = $query->where($column, 'like', $prefix.'%')
            ->select($column)
            ->orderByRaw('CAST(SUBSTRING('.$column.', 2) AS UNSIGNED) DESC')
            ->value($column);

        $nextNumber = $latest ? ((int) substr($latest, 1)) + 1 : 1;

        return $prefix.str_pad((string) $nextNumber, $padLength, '0', STR_PAD_LEFT);
    }

    protected function applyAudit(Model $model, ?User $user, bool $creating = false): void
    {
        $userId = $user?->id;

        if ($creating) {
            $model->setAttribute('created_by', $model->getAttribute('created_by') ?: $userId);
            $model->setAttribute('created_at', $model->getAttribute('created_at') ?: now());
        }

        $model->setAttribute('updated_by', $userId);
        $model->setAttribute('updated_at', now());
    }

    protected function ticketStatuses(): array
    {
        return [
            'open'      => Flow::labelForState('open'),
            'on_handle' => Flow::labelForState('on_handle'),
            'done_it'   => Flow::labelForState('done_it'),
            'rehandle'  => Flow::labelForState('rehandle'),
            'closed'    => Flow::labelForState('closed'),
        ];
    }

    protected function approvalMeta(?string $approval): array
    {
        return match ($approval) {
            'Y' => ['label' => 'Approved', 'class' => 'success'],
            'N' => ['label' => 'Rejected', 'class' => 'danger'],
            default => ['label' => 'Waiting', 'class' => 'warning'],
        };
    }

    protected function calcHealthScore(?float $avgRating, int $ticketsThisMonth, int $ticketsLastMonth): int
    {
        $ratingScore   = $avgRating !== null ? ($avgRating / 5) * 100 : 50;
        $activityScore = $ticketsThisMonth > 0 ? 100 : ($ticketsLastMonth > 0 ? 50 : 0);
        return (int) round($ratingScore * 0.6 + $activityScore * 0.4);
    }

    protected function authorizePermission(User $user, string $permission): void
    {
        if (! $user->hasPermission($permission)) {
            throw new HttpException(403, 'Anda tidak memiliki akses untuk fitur ini.');
        }
    }

    protected function authorizeAnyRole(User $user, array $roles): void
    {
        if (! $user->hasAnyRole($roles)) {
            throw new HttpException(403, 'Role Anda tidak diizinkan untuk aksi ini.');
        }
    }

    protected function authorizePermissionOrRole(User $user, string $permission, array $roles): void
    {
        if (! $user->hasPermission($permission) && ! $user->hasAnyRole($roles)) {
            throw new HttpException(403, 'Anda tidak memiliki akses untuk fitur ini.');
        }
    }
}
