<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;

class DataScopeService
{
    public function applyTicketScope(EloquentBuilder|QueryBuilder $query, User $user, array $columns = []): void
    {
        $creatorColumn = $columns['creator'] ?? 'tickets.created_by';
        $clientColumn = $columns['client'] ?? 'projects.client_id';
        $assignedColumns = (array) ($columns['assigned'] ?? ['tickets.assigned_user_id']);

        switch ($user->dataScope()) {
            case User::SCOPE_SELF:
                $query->where($creatorColumn, $user->id);
                break;

            case User::SCOPE_CLIENT:
                if ($user->clientid) {
                    $query->where($clientColumn, $user->clientid);
                } else {
                    $query->whereRaw('1 = 0');
                }
                break;

            case User::SCOPE_ASSIGNED:
                $query->where(function ($builder) use ($assignedColumns, $user) {
                    foreach ($assignedColumns as $column) {
                        $builder->orWhere($column, $user->id);
                    }
                });
                break;

            default:
                break;
        }
    }
}
