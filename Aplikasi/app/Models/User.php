<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class User extends Model
{
    public const SCOPE_ALL = 'all';

    public const SCOPE_SELF = 'self';

    public const SCOPE_CLIENT = 'client';

    public const SCOPE_ASSIGNED = 'assigned';

    public const ROLE_ADMIN = 'A';

    public const ROLE_MANAGER = 'M';

    public const ROLE_ENGINEER = 'I';

    public const ROLE_CLIENT = 'C';

    public const ROLE_SUPER_CLIENT = 'S';

    public const PERMISSION_DASHBOARD_VIEW = 'dashboard.view';

    public const PERMISSION_TICKET_VIEW = 'ticket.view';

    public const PERMISSION_TICKET_CREATE = 'ticket.create';

    public const PERMISSION_TICKET_UPDATE = 'ticket.update';

    public const PERMISSION_TICKET_APPROVE = 'ticket.approve';

    public const PERMISSION_TICKET_ASSIGN = 'ticket.assign';

    public const PERMISSION_TICKET_DELETE = 'ticket.delete';

    public const PERMISSION_TELEGRAM_VIEW = 'telegram.view';

    public const PERMISSION_REPORT_VIEW = 'report.view';

    public const PERMISSION_SLA_VIEW = 'sla.view';

    public const PERMISSION_FEEDBACK_VIEW = 'feedback.view';

    public const PERMISSION_CLIENT_VIEW_ALL = 'client.view';

    public const PERMISSION_INVOICE_VIEW = 'invoice.view';

    public const PERMISSION_CLIENT_MANAGE = 'client.manage';

    public const PERMISSION_PROJECT_MANAGE = 'project.manage';

    public const PERMISSION_MODULE_MANAGE = 'module.manage';

    public const PERMISSION_USER_MANAGE = 'user.manage';

    public const PERMISSION_TYPE_MANAGE = 'type.manage';

    public const PERMISSION_MANDAYS_MANAGE = 'mandays.manage';

    public const PERMISSION_MENU_MANAGE = 'menu.manage';

    public const PERMISSION_ROLE_MANAGE = 'role.manage';

    public const PERMISSION_PERMISSION_MANAGE = 'permission.manage';

    protected $table = 'users';

    protected $guarded = [];

    protected ?array $resolvedPermissions = null;

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role', 'user_id', 'role_id');
    }

    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'assigned_user_id', 'id');
    }

    public function roleLabel(): string
    {
        return match ($this->primaryRoleCode()) {
            self::ROLE_CLIENT => 'Client',
            self::ROLE_SUPER_CLIENT => 'Super Client',
            self::ROLE_ENGINEER => 'IT / Developer',
            self::ROLE_MANAGER => 'Manager',
            self::ROLE_ADMIN => 'Admin',
            default => 'Unknown',
        };
    }

    public function workspaceLabel(): string
    {
        return match ($this->primaryRoleCode()) {
            self::ROLE_CLIENT => 'Client Portal',
            self::ROLE_SUPER_CLIENT => 'Super Client Portal',
            self::ROLE_ENGINEER => 'Engineer Queue',
            self::ROLE_MANAGER => 'Manager Review',
            self::ROLE_ADMIN => 'Admin Control',
            default => 'Support Workspace',
        };
    }

    public function permissions(): array
    {
        if ($this->resolvedPermissions !== null) {
            return $this->resolvedPermissions;
        }

        if (!$this->exists) {
            return $this->resolvedPermissions = [];
        }

        return $this->resolvedPermissions = DB::table('permissions')
            ->join('permission_role', 'permission_role.permission_id', '=', 'permissions.id')
            ->join('user_role', 'user_role.role_id', '=', 'permission_role.role_id')
            ->where('user_role.user_id', $this->id)
            ->distinct()
            ->pluck('permissions.code')
            ->all();
    }

    public function primaryRoleCode(): string
    {
        if ($this->relationLoaded('roles') && $this->roles->isNotEmpty()) {
            return $this->normalizeRoleCode((string) $this->roles->first()->code);
        }

        if ($this->exists) {
            $roleCode = $this->roles()->orderBy('roles.id')->value('code');
            if ($roleCode) {
                return $this->normalizeRoleCode((string) $roleCode);
            }
        }

        return '';
    }

    public function hasRole(string $role): bool
    {
        return $this->primaryRoleCode() === $this->normalizeRoleCode($role);
    }

    public function hasAnyRole(array $roles): bool
    {
        $normalized = array_map(fn(string $role) => $this->normalizeRoleCode($role), $roles);

        return in_array($this->primaryRoleCode(), $normalized, true);
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }

    public function dataScope(): string
    {
        if ($this->relationLoaded('roles') && $this->roles->isNotEmpty()) {
            return $this->normalizeDataScope((string) ($this->roles->first()->data_scope ?: $this->defaultDataScope()));
        }

        if ($this->exists) {
            $scope = $this->roles()->orderBy('roles.id')->value('data_scope');
            if ($scope) {
                return $this->normalizeDataScope((string) $scope);
            }
        }

        return $this->defaultDataScope();
    }

    public function canFilterAllClients(): bool
    {
        return $this->dataScope() === self::SCOPE_ALL || $this->hasPermission(self::PERMISSION_CLIENT_VIEW_ALL);
    }

    public function syncAuthorization(string $roleCode): void
    {
        $role = Role::where('code', $roleCode)->first();

        if ($role && $this->exists) {
            $this->roles()->sync([$role->id]);
        }
        $this->resolvedPermissions = null;
    }

    public function getUseridAttribute(): ?string
    {
        return $this->username;
    }

    public function setUseridAttribute(?string $value): void
    {
        $this->attributes['username'] = $value;
    }

    public function getNamaAttribute(): ?string
    {
        return $this->name;
    }

    public function setNamaAttribute(?string $value): void
    {
        $this->attributes['name'] = $value;
    }

    public function getNohpAttribute(): ?string
    {
        return $this->phone;
    }

    public function setNohpAttribute(?string $value): void
    {
        $this->attributes['phone'] = $value ?? '';
    }

    public function getClientidAttribute(): ?int
    {
        return isset($this->attributes['client_id']) ? (int) $this->attributes['client_id'] : null;
    }

    public function setClientidAttribute(?int $value): void
    {
        $this->attributes['client_id'] = $value;
    }

    public function getLevelUserAttribute(): string
    {
        return $this->primaryRoleCode();
    }

    public function verifyPassword(string $plain): bool
    {
        return Hash::check($plain, $this->password) || $this->password === md5($plain);
    }

    public function workspaceSide(): string
    {
        return $this->hasAnyRole([self::ROLE_CLIENT, self::ROLE_SUPER_CLIENT]) ? 'client' : 'internal';
    }

    public function isClientSide(): bool
    {
        return $this->workspaceSide() === 'client';
    }

    protected function normalizeRoleCode(string $roleCode): string
    {
        return strtoupper(trim($roleCode));
    }

    protected function normalizeDataScope(string $scope): string
    {
        return match (strtolower(trim($scope))) {
            self::SCOPE_SELF => self::SCOPE_SELF,
            self::SCOPE_CLIENT => self::SCOPE_CLIENT,
            self::SCOPE_ASSIGNED => self::SCOPE_ASSIGNED,
            default => self::SCOPE_ALL,
        };
    }

    protected function defaultDataScope(): string
    {
        return match ($this->primaryRoleCode()) {
            self::ROLE_CLIENT => self::SCOPE_SELF,
            self::ROLE_SUPER_CLIENT => self::SCOPE_CLIENT,
            self::ROLE_ENGINEER => self::SCOPE_ASSIGNED,
            default => self::SCOPE_ALL,
        };
    }
}
