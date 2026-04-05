<?php

namespace App\Support;

use App\Models\SidebarAccess;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class SidebarMenu
{
    public static function definitions(): array
    {
        return [
            'dashboard' => ['label' => 'Dashboard', 'route' => 'home', 'active' => ['home'], 'default_roles' => ['superadmin', 'admin', 'student', 'homeroom_teacher']],
            'events' => ['label' => 'Event', 'route' => 'events.index', 'active' => ['events.*'], 'default_roles' => ['superadmin', 'admin', 'student', 'homeroom_teacher']],
            'classmeet_flow' => ['label' => 'Alur Classmeet', 'route' => 'classmeet-flow.index', 'active' => ['classmeet-flow.*'], 'default_roles' => ['superadmin', 'admin']],
            'classmeet_monitoring' => ['label' => 'Kelas Belum Daftar', 'route' => 'classmeet-monitoring.index', 'active' => ['classmeet-monitoring.*'], 'default_roles' => ['superadmin', 'admin']],
            'users' => ['label' => 'Data User', 'route' => 'users.index', 'active' => ['users.*'], 'default_roles' => ['superadmin', 'admin']],
            'settings' => ['label' => 'Setting', 'route' => 'settings.index', 'active' => ['settings.*'], 'default_roles' => ['superadmin']],
            'backup' => ['label' => 'Backup DB', 'route' => 'backup.index', 'active' => ['backup.*'], 'default_roles' => ['superadmin']],
            'activity_log' => ['label' => 'Activity Log', 'route' => 'activity-log.index', 'active' => ['activity-log.*'], 'default_roles' => ['superadmin']],
            'recycle_bin' => ['label' => 'Recycle Bin', 'route' => 'recycle-bin.index', 'active' => ['recycle-bin.*'], 'default_roles' => ['superadmin']],
            'sidebar_access' => ['label' => 'Hak Akses', 'route' => 'sidebar-access.index', 'active' => ['sidebar-access.*'], 'default_roles' => ['superadmin']],
            'student_registrations' => ['label' => 'Pendaftaran Saya', 'route' => 'student.events', 'active' => ['student.events*'], 'default_roles' => ['student']],
            'homeroom_students' => ['label' => 'Pantau Kelas', 'route' => 'homeroom.students', 'active' => ['homeroom.students'], 'default_roles' => ['homeroom_teacher']],
        ];
    }

    public static function configurableDefinitions(): array
    {
        return collect(self::definitions())
            ->except(['dashboard', 'events'])
            ->all();
    }

    public static function itemsForUser(?User $user): array
    {
        if (! $user || ! $user->role) {
            return [];
        }

        $roleSlug = $user->role->slug;
        $roleId = (int) $user->role_id;
        $overrides = self::overridesByRole($roleId);

        $items = [];
        foreach (self::definitions() as $key => $meta) {
            $items[] = [
                'key' => $key,
                'label' => $meta['label'],
                'route' => $meta['route'],
                'active' => $meta['active'],
                'allowed' => self::isAllowedForRole($key, $roleSlug, $overrides),
            ];
        }

        return $items;
    }

    public static function canAccess(?User $user, string $menuKey): bool
    {
        if (! $user || ! $user->role) {
            return false;
        }

        $definitions = self::definitions();
        if (! isset($definitions[$menuKey])) {
            return false;
        }

        $overrides = self::overridesByRole((int) $user->role_id);

        return self::isAllowedForRole($menuKey, $user->role->slug, $overrides);
    }

    public static function matrixForRoles(iterable $roles): array
    {
        $definitions = self::definitions();
        $matrix = [];

        foreach ($roles as $role) {
            $overrides = self::overridesByRole((int) $role->id);
            $row = [];

            foreach (array_keys($definitions) as $key) {
                $row[$key] = self::isAllowedForRole($key, (string) $role->slug, $overrides);
            }

            $matrix[(int) $role->id] = $row;
        }

        return $matrix;
    }

    private static function isAllowedForRole(string $menuKey, string $roleSlug, array $overrides): bool
    {
        if (in_array($menuKey, ['dashboard', 'events'], true)) {
            return true;
        }

        if ($roleSlug === 'superadmin' && in_array($menuKey, ['sidebar_access', 'recycle_bin'], true)) {
            return true;
        }

        if (array_key_exists($menuKey, $overrides)) {
            return (bool) $overrides[$menuKey];
        }

        $definition = self::definitions()[$menuKey] ?? null;
        if (! $definition) {
            return false;
        }

        return in_array($roleSlug, $definition['default_roles'], true);
    }

    private static function overridesByRole(int $roleId): array
    {
        if ($roleId <= 0 || ! Schema::hasTable('sidebar_accesses')) {
            return [];
        }

        return SidebarAccess::query()
            ->where('role_id', $roleId)
            ->pluck('is_allowed', 'menu_key')
            ->map(fn ($value) => (bool) $value)
            ->toArray();
    }
}
