<?php

namespace App\Http\Controllers;

use App\Models\AppActivityLog;
use App\Models\BackupLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function index(): View
    {
        return $this->renderPage('superadmin.backupdatabase', [
            'logs' => BackupLog::with('user')->latest()->take(20)->get(),
        ]);
    }

    public function activityLog(): View
    {
        $viewer = auth()->user();
        $isSuperadmin = $viewer?->hasRole('superadmin') ?? false;

        if (! Schema::hasTable('app_activity_logs')) {
            $logs = new LengthAwarePaginator([], 0, 25, 1);

            return $this->renderPage('superadmin.activitylog', [
                'logs' => $logs,
                'totalLogs' => 0,
                'latestActivityAt' => null,
                'tableMissing' => true,
            ]);
        }

        $activityQuery = AppActivityLog::query()->latest('created_at');
        if (! $isSuperadmin) {
            $activityQuery->where('actor_role', '!=', 'superadmin');
        }
        $logs = $activityQuery->paginate(25);

        $totalLogs = AppActivityLog::query()
            ->when(! $isSuperadmin, fn ($query) => $query->where('actor_role', '!=', 'superadmin'))
            ->count();

        $latestActivityAt = AppActivityLog::query()
            ->when(! $isSuperadmin, fn ($query) => $query->where('actor_role', '!=', 'superadmin'))
            ->latest('created_at')
            ->value('created_at');

        return $this->renderPage('superadmin.activitylog', [
            'logs' => $logs,
            'totalLogs' => $totalLogs,
            'latestActivityAt' => $latestActivityAt,
            'tableMissing' => false,
        ]);
    }

    public function export(): StreamedResponse
    {
        $databaseName = config('database.connections.mysql.database');
        $tables = collect(DB::select('SHOW TABLES'))->map(function ($row) {
            return array_values((array) $row)[0];
        })->toArray();

        $sql = [];
        $sql[] = '-- Classmeet SQL Backup';
        $sql[] = '-- Generated at: '.now()->toDateTimeString();
        $sql[] = '-- Database: '.$databaseName;
        $sql[] = 'SET FOREIGN_KEY_CHECKS=0;';

        foreach ($tables as $table) {
            $create = DB::select("SHOW CREATE TABLE `{$table}`")[0];
            $createStmt = $create->{'Create Table'};

            $sql[] = "DROP TABLE IF EXISTS `{$table}`;";
            $sql[] = $createStmt.';';

            $rows = DB::table($table)->get();
            foreach ($rows as $row) {
                $values = array_map(function ($value) {
                    if (is_null($value)) {
                        return 'NULL';
                    }

                    return DB::getPdo()->quote((string) $value);
                }, array_values((array) $row));

                $sql[] = "INSERT INTO `{$table}` VALUES (".implode(', ', $values).');';
            }
        }

        $sql[] = 'SET FOREIGN_KEY_CHECKS=1;';

        $filename = 'backup_'.now()->format('Ymd_His').'_'.Str::random(5).'.sql';
        $path = 'backups/'.$filename;
        Storage::disk('local')->put($path, implode("\n", $sql));

        BackupLog::create([
            'user_id' => auth()->id(),
            'action' => 'export',
            'file_name' => $filename,
            'notes' => 'Export database manual.',
        ]);

        return Storage::disk('local')->download($path, $filename);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'sql_file' => ['required', 'file', 'mimes:sql,txt', 'max:10240'],
        ]);

        $file = $request->file('sql_file');
        $contents = file_get_contents($file->getRealPath());

        DB::unprepared($contents);

        BackupLog::create([
            'user_id' => auth()->id(),
            'action' => 'import',
            'file_name' => $file->getClientOriginalName(),
            'notes' => 'Import database manual.',
        ]);

        return back()->with('success', 'Import SQL berhasil dijalankan.');
    }
}
