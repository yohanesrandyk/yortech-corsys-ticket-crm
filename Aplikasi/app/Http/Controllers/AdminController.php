<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

abstract class AdminController extends Controller
{
    protected function authorizedUser(Request $request, string $permission): User
    {
        $ticketUser = $this->ticketUser($request);
        $this->authorizePermission($ticketUser, $permission);

        return $ticketUser;
    }

    protected function masterViewData(User $ticketUser): array
    {
        return [
            'ticketUser' => $ticketUser,
        ];
    }

    protected function roleOptions(): array
    {
        return [
            User::ROLE_ADMIN => 'Admin',
            User::ROLE_MANAGER => 'Manager',
            User::ROLE_ENGINEER => 'IT / Developer',
            User::ROLE_CLIENT => 'Client',
            User::ROLE_SUPER_CLIENT => 'Super Client',
        ];
    }

    protected function dataScopeOptions(): array
    {
        return [
            User::SCOPE_ALL => 'Semua Data',
            User::SCOPE_CLIENT => 'Per Client',
            User::SCOPE_ASSIGNED => 'Assigned ke User',
            User::SCOPE_SELF => 'Data Buatan Sendiri',
        ];
    }

}
