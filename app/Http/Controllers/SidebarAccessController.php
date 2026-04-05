<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SidebarAccess;
use App\Support\SidebarMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SidebarAccessController extends Controller
{
    public function index(): View
    {
        $roles = Role::orderBy('id')->get();
        $menus = SidebarMenu::configurableDefinitions();
        $matrix = SidebarMenu::matrixForRoles($roles);

        return $this->renderPage('superadmin.permission', [
            'roles' => $roles,
            'menus' => $menus,
            'matrix' => $matrix,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('sidebar_accesses')) {
            return back()->with('error', 'Tabel sidebar_accesses belum tersedia. Jalankan migrate terlebih dahulu.');
        }

        $menus = array_keys(SidebarMenu::configurableDefinitions());
        $roleIds = Role::pluck('id')->toArray();
        $superadminRoleId = (int) Role::where('slug', 'superadmin')->value('id');

        $validated = $request->validate([
            'access' => ['array'],
            'access.*' => ['array'],
            'access.*.*' => ['nullable', Rule::in($menus)],
        ]);

        $selected = $validated['access'] ?? [];

        DB::transaction(function () use ($roleIds, $selected, $menus, $superadminRoleId) {
            SidebarAccess::whereIn('role_id', $roleIds)->delete();

            $rows = [];
            $now = now();

            foreach ($roleIds as $roleId) {
                $roleSelected = array_values(array_intersect($menus, $selected[$roleId] ?? []));
                foreach ($menus as $menuKey) {
                    $isAllowed = in_array($menuKey, $roleSelected, true);
                    if ($menuKey === 'dashboard') {
                        $isAllowed = true;
                    }
                    if ($menuKey === 'sidebar_access' && $superadminRoleId === (int) $roleId) {
                        $isAllowed = true;
                    }

                    $rows[] = [
                        'role_id' => $roleId,
                        'menu_key' => $menuKey,
                        'is_allowed' => $isAllowed,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            SidebarAccess::insert($rows);
        });

        return back()->with('success', 'Hak akses sidebar berhasil diperbarui.');
    }
}
