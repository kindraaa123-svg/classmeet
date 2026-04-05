<?php

namespace App\Support;

use App\Models\AppActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ActivityLogger
{
    private static ?bool $logTableExists = null;

    public static function log(string $actionKey, array $data = [], ?Request $request = null, ?User $actor = null): void
    {
        if (! self::canWrite()) {
            return;
        }

        try {
            $actor ??= auth()->user();
            $request ??= request();

            AppActivityLog::create([
                'user_id' => $actor?->id,
                'actor_name' => $data['actor_name'] ?? ($actor?->name),
                'actor_role' => $data['actor_role'] ?? ($actor?->role?->slug),
                'action_key' => $actionKey,
                'action_label' => $data['action_label'] ?? $actionKey,
                'module' => $data['module'] ?? null,
                'target_type' => $data['target_type'] ?? null,
                'target_id' => $data['target_id'] ?? null,
                'target_label' => $data['target_label'] ?? null,
                'ip_address' => $data['ip_address'] ?? ($request?->ip()),
                'description' => $data['description'] ?? null,
                'metadata' => $data['metadata'] ?? null,
            ]);
        } catch (Throwable) {
            // Do not interrupt main flow when activity logging fails.
        }
    }

    private static function canWrite(): bool
    {
        if (self::$logTableExists !== null) {
            return self::$logTableExists;
        }

        self::$logTableExists = Schema::hasTable('app_activity_logs');

        return self::$logTableExists;
    }
}
