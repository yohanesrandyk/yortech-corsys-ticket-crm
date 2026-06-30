<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends AdminController
{
    public function index(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MENU_MANAGE);

        return view('menus.index', $this->masterViewData($ticketUser) + [
            'menus' => Menu::with(['parent', 'permissions'])->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MENU_MANAGE);

        return view('menus.form', $this->masterViewData($ticketUser) + $this->menuFormData(new Menu(), false));
    }

    public function edit(Request $request, string $menuId): View
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MENU_MANAGE);
        $menu = Menu::with(['permissions'])->findOrFail((int) $menuId);

        return view('menus.form', $this->masterViewData($ticketUser) + $this->menuFormData($menu, true));
    }

    public function store(Request $request): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MENU_MANAGE);
        $payload = $this->validateMenu($request);

        $menu = new Menu($this->mapMenuPayload($payload));
        $this->applyAudit($menu, $ticketUser, true);
        $menu->save();
        $menu->permissions()->sync($payload['permission_ids'] ?? []);

        return redirect()->route('menus.index')->with('ticket_success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, string $menuId): RedirectResponse
    {
        $ticketUser = $this->authorizedUser($request, User::PERMISSION_MENU_MANAGE);
        $menu = Menu::findOrFail((int) $menuId);
        $payload = $this->validateMenu($request, $menu->id);

        $menu->fill($this->mapMenuPayload($payload));
        $this->applyAudit($menu, $ticketUser);
        $menu->save();
        $menu->permissions()->sync($payload['permission_ids'] ?? []);

        return redirect()->route('menus.index')->with('ticket_success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Request $request, string $menuId): RedirectResponse
    {
        $this->authorizedUser($request, User::PERMISSION_MENU_MANAGE);
        Menu::findOrFail((int) $menuId)->delete();

        return redirect()->route('menus.index')->with('ticket_success', 'Menu berhasil dihapus.');
    }

    protected function menuFormData(Menu $menu, bool $isEdit): array
    {
        return [
            'menu' => $menu,
            'isEdit' => $isEdit,
            'menuParents' => Menu::orderBy('name')->get(),
            'permissions' => Permission::orderBy('name')->get(),
        ];
    }

    protected function validateMenu(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:100', $ignoreId ? 'unique:menus,code,'.$ignoreId : 'unique:menus,code'],
            'parent_id' => ['nullable', 'integer', 'exists:menus,id'],
            'name' => ['required', 'string', 'max:255'],
            'route_name' => ['nullable', 'string', 'max:255'],
            'route_params' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
        ]);
    }

    protected function mapMenuPayload(array $payload): array
    {
        return [
            'code' => $payload['code'],
            'parent_id' => $payload['parent_id'] ?? null,
            'name' => $payload['name'],
            'route_name' => $payload['route_name'] ?? null,
            'route_params' => filled($payload['route_params'] ?? null) ? (function ($qs) { parse_str($qs, $arr); return $arr ?: null; })($payload['route_params']) : null,
            'icon' => $payload['icon'] ?? null,
            'sort_order' => $payload['sort_order'] ?? 0,
            'is_active' => (bool) ($payload['is_active'] ?? false),
        ];
    }
}
